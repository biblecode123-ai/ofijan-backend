# University profile JSON import / export

One JSON object fills one `/student/universities/{slug}` page.

| Endpoint | Who | What |
|---|---|---|
| `POST /api/v1/universities/import` (`?dry_run=1`) | admin, encoder | Import one object, a list, or `{"universities": [...]}`. Also accepts multipart `file` (.json). |
| `GET /api/v1/universities/{id or slug}/export` | admin, encoder | The page as JSON, in the same shape the import takes. |
| `GET /api/v1/universities/{id or slug}/programs` | public | Active programs. |
| `PUT /api/v1/universities/{id or slug}/programs` | admin, encoder | Replace the programs list: `{"programs": [...]}`. |

The detail endpoint `GET /universities/{slug}` now also returns `programs`.

## Rules
- Matched by `id`, then `slug`, then `name_en`; otherwise created (`name_en` required).
- Only keys that are present are written. Leave `programs` out to keep the current list; send `"programs": []` to remove them all. Same for `campuses`, `travel_route`, `social_media`.
- Campuses are matched by name and programs by name + degree level, so re-imports keep their ids.
- The whole file is validated first; if any item has an error, nothing is saved.
- An existing university's slug is not changed unless the item is matched by `id`.

## Allowed values
- `institution_type`: Public, Private
- `cost_of_living_index`: Low, Medium, High
- `travel_route.primary_transport`: Bus, Flight, Both
- `social_media[].platform`: Telegram, Facebook, TikTok, YouTube, X (`website` goes to `official_website`)
- `programs[].degree_level`: Certificate, Diploma, Bachelor, Master, PhD, Specialty (aliases such as BSc, MSc, MD, Masters are accepted)
- `programs[].study_modes`: Regular, Extension, Weekend, Summer, Distance, Online
- `programs[].campus`: must be the name of one of the university's campuses

## Example
```json
{
  "slug": "adama-general-hospital-medical-college",
  "name_en": "Adama General Hospital Medical College",
  "name_am": "",
  "short_name": "AGHMC",
  "institution_type": "Public",
  "city": "Adama",
  "region": "Oromia",
  "description": "…",
  "campuses": [{ "name": "Main Campus", "city": "Adama" }],
  "travel_route": { "primary_transport": "Bus", "major_transit_cities": ["Bishoftu", "Mojo"], "estimated_duration": "1.5 hours" },
  "social_media": [{ "platform": "Telegram", "url": "https://t.me/example" }],
  "programs": [
    { "name": "Doctor of Medicine", "college": "School of Medicine", "degree_level": "Bachelor", "duration_years": 6, "study_modes": ["Regular"], "campus": "Main Campus" }
  ]
}
```
