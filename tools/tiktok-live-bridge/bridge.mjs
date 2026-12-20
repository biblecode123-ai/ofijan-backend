#!/usr/bin/env node
/**
 * Ofijan TikTok LIVE bridge.
 *
 * Runs on the streamer's computer during a live quiz show. It reads the
 * comments of a TikTok LIVE and sends them to Ofijan in small batches, so
 * viewers can answer by commenting A, B, C or D. Ofijan decides which
 * comments count (first answer per viewer, inside the question window).
 *
 * Uses tiktok-live-connector, an unofficial, reverse-engineered library. It
 * can stop working when TikTok changes things. It only READS comments; it
 * never posts from your account.
 *
 *   TIKTOK_USERNAME=myaccount LIVE_CODE=K7Q2XM BRIDGE_TOKEN=... node bridge.mjs
 *
 * Optional: OFIJAN_API (default https://2019api.ofijan.com/api/v1),
 *           FLUSH_MS (default 500).
 */

/** The fields Ofijan needs from one chat event, or null for a non-answer. */
export function toAnswer(event) {
  const comment = String(event?.content ?? event?.comment ?? '').trim();
  if (!/^([A-Fa-f]|[1-6])(?![\p{L}\p{N}])/u.test(comment)) return null;

  const user = event?.user ?? {};
  const userId = String(user.id ?? user.userId ?? event?.userId ?? '').trim();
  const uniqueId = String(user.uniqueId ?? user.displayId ?? event?.uniqueId ?? '').trim();
  if (!userId && !uniqueId) return null;

  let at = Number(event?.common?.createTime ?? event?.createTime ?? 0);
  if (at > 0 && at < 1e12) at *= 1000; // seconds -> ms
  return {
    user_id: (userId || uniqueId).slice(0, 64),
    unique_id: uniqueId.slice(0, 64) || null,
    nickname: String(user.nickname ?? uniqueId ?? 'TikTok viewer').slice(0, 120),
    comment: comment.slice(0, 20),
    ...(at > 0 ? { at: Math.round(at) } : {}),
  };
}

async function main() {
  const { TikTokLiveConnection, WebcastEvent } = await import('tiktok-live-connector');
  const username = (process.env.TIKTOK_USERNAME || process.argv[2] || '').replace(/^@/, '');
  const code = (process.env.LIVE_CODE || process.argv[3] || '').toUpperCase();
  const token = process.env.BRIDGE_TOKEN || process.argv[4] || '';
  const api = (process.env.OFIJAN_API || 'https://2019api.ofijan.com/api/v1').replace(/\/+$/, '');
  const flushMs = Math.max(200, Number(process.env.FLUSH_MS) || 500);

  if (!username || !code || !token) {
    console.error('Usage: TIKTOK_USERNAME=you LIVE_CODE=ABC123 BRIDGE_TOKEN=... node bridge.mjs');
    console.error('Get the show code and bridge token from the CMS: Quizzes > Live show.');
    process.exit(1);
  }

  let queue = [];
  let sent = 0;
  let counted = 0;

  const flush = async () => {
    if (queue.length === 0) return;
    const batch = queue.splice(0, 500);
    try {
      const res = await fetch(`${api}/live-quiz/${code}/tiktok`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Live-Bridge-Token': token },
        body: JSON.stringify({ answers: batch }),
      });
      if (res.status === 401) {
        console.error('Ofijan refused the bridge token. Copy a fresh one from the CMS and restart.');
        process.exit(2);
      }
      const body = await res.json().catch(() => ({}));
      sent += batch.length;
      counted += body?.data?.accepted ?? 0;
      process.stdout.write(`\rSent ${sent} answers, ${counted} counted. Show: ${body?.data?.status ?? '?'}      `);
    } catch (err) {
      // Keep the answers for the next try; the show window decides if they still count.
      queue = batch.concat(queue).slice(0, 5000);
      console.error(`\nCould not reach Ofijan (${err.message}). Retrying…`);
    }
  };
  setInterval(flush, flushMs);

  const connection = new TikTokLiveConnection(username);
  connection.on(WebcastEvent.CHAT, (event) => {
    const answer = toAnswer(event);
    if (answer) queue.push(answer);
  });
  connection.on(WebcastEvent.STREAM_END, () => {
    console.log('\nThe TikTok LIVE ended.');
    flush().finally(() => process.exit(0));
  });

  try {
    const state = await connection.connect();
    console.log(`Connected to @${username}'s LIVE (room ${state.roomId}). Sending answers to show ${code}.`);
  } catch (err) {
    console.error(`Could not connect to @${username}'s LIVE. Is it live right now? (${err.message})`);
    process.exit(1);
  }
}

if (import.meta.url === `file://${process.argv[1]}` || process.argv[1]?.endsWith('bridge.mjs')) {
  main();
}
