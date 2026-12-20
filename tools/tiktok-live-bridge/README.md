# Ofijan TikTok LIVE bridge

Lets TikTok viewers answer an Ofijan live quiz show by commenting **A**, **B**, **C** or **D** (or 1–4).

## Before you go live

1. In the CMS, open **Quizzes → Live show**, pick a quiz and tick **Let TikTok viewers answer in the comments**. Copy the **show code** and the **bridge token** (the token is shown once; use *New token* if you lose it).
2. On the computer you stream from, install Node.js 18 or newer, then in this folder run `npm install`.

## During the show

Start your TikTok LIVE first, then:

```bash
TIKTOK_USERNAME=your_tiktok_name LIVE_CODE=K7Q2XM BRIDGE_TOKEN=paste-token-here npm start
```

On Windows PowerShell:

```powershell
$env:TIKTOK_USERNAME="your_tiktok_name"; $env:LIVE_CODE="K7Q2XM"; $env:BRIDGE_TOKEN="paste-token-here"; npm start
```

Put the stage screen (`https://ofijan.com/leagues/<league id>/live`, or `https://ofijan.com/live/<code>`) in TikTok LIVE Studio or OBS as a browser source, 1080×1920.

## How answers are counted

- Only a comment that **starts with a single letter A–F or digit 1–6** counts, so "Abebe" or "100" don't.
- Each viewer's **first** answer to a question counts.
- TikTok viewers see the stream a few seconds late, so the show accepts their answers for a few seconds after the timer (the *TikTok delay* set in the CMS, 5 s by default) and measures their speed from when they saw the question.
- TikTok viewers appear on the show board by their TikTok nickname. They don't earn Ofijan XP, because they have no Ofijan account; players on ofijan.com do.

## Good to know

This uses [`tiktok-live-connector`](https://github.com/zerodytrash/TikTok-Live-Connector), an **unofficial** library that reads TikTok's internal live service. It can stop working without warning when TikTok changes things, and you use it at your own risk. The bridge only reads comments; it never posts from your account. If it breaks, the show still works for everyone answering on ofijan.com.
