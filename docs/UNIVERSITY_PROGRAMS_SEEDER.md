# University programs seeder

The source-backed catalogue is maintained in
`database/seeders/UniversityProgramsSeeder.php`.

Run it after the university and university-program migrations have been applied:

```bash
php artisan db:seed --class=UniversityProgramsSeeder
```

## Safety behavior

- Matches institutions by exact database slug; it does not create institutions.
- Matches a program by university, case-insensitive name, and degree level.
- Creates missing records and updates verified non-empty descriptive fields.
- Preserves existing program IDs, CMS moderation (`is_active`) and manual `sort_order`.
- Does not delete or deactivate any program omitted from a source list.
- Leaves unknown duration, study mode, admission requirements and campus unfilled.
- Treats specialty, subspecialty and professional doctorate as separate degree-level values.

**Important production limitation:** this remains an additive seeder. It will not remove the previously imported incorrect records. Do not describe the existing 464 rows as corrected merely because this revised seeder has run. A separate reviewed reconciliation is required to identify and retire inaccurate legacy rows safely.

## Official sources reviewed

| Institution | Official source(s) | Scope represented in this seeder |
|---|---|---|
| Addis Ababa University | https://admission.aau.edu.et/UndergraduateProgramsOnly | The admissions directory's 68 published undergraduate entries, including the two freshman entry streams exactly as counted by AAU. The streams are not majors and should be displayed as entry streams in the UI. |
| Addis Ababa Science & Technology University | https://www.aastu.edu.et/registrar/ and https://www.aastu.edu.et/college-of-engineering/ | The Registrar's 13 undergraduate programs and two MBA specializations. The MBA specializations are represented as named MBA pathways, not separate undergraduate degrees. |
| Haramaya University | https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/ and https://www.haramaya.edu.et/postgraduate/postgraduate-program/postgraduate-academic-programs/ | Undergraduate directory plus the postgraduate directory's master's, PhD, DrPH, specialty and subspecialty entries. |
| Arba Minch University | https://www.amu.edu.et/en/academic-programs; https://www.amu.edu.et/en/fece-academic-programs; https://amu.edu.et/en/biology; https://www.amu.edu.et/en/home-fmh; https://amu.edu.et/en/awti-water-supply-and-environmental-engineering; https://www.amu.edu.et/en/college-of-agriculture-home; https://www.amu.edu.et/en/about-college-of-business-and-economics; https://www.amu.edu.et/en/academics/main-menu-schools/sawla-campus | Programs transcribed from multiple faculty, college and campus pages. AMU's pages are distributed and some are old/undated; the dataset is not a certified complete current intake list. |
| Bahir Dar University | https://bdu.edu.et/registrar/node/154; https://bdu.edu.et/registrar/sites/default/files/2025-08/All%20Programs.pdf; https://www.bdu.edu.et/cde/ug-extension; https://www.bdu.edu.et/cde/ug-distance; https://bdu.edu.et/cde/index.php/de/node/140; https://bdu.edu.et/cobe/fr/node/192?language=fr | Postgraduate catalogue plus selected first-degree programs explicitly listed in the Registrar's 2025 catalogue and current CDE extension, distance and summer pages. The undergraduate selection includes published delivery modes; it is not represented as the complete regular-intake catalogue. |
| Jimma University | https://ju.edu.et/?q=list-all-programmes-jimma-university and the official Registrar postgraduate publication | Selected undergraduate and postgraduate entries across technology, natural sciences, social sciences, business, law, education and agriculture. Not a certified complete intake list. |
| Dire Dawa University | https://www.ddu.edu.et/public/uploads/attachment/attachment_20251112175336.pdf | Programs transcribed from the 2025/2026 Registrar Student Handbook, including undergraduate and graduate entries. |
| Dilla University | https://portal.du.edu.et/Web/ProgramList | Normalized degree names from the live Registrar portal. Duplicate delivery variants, unit labels, malformed rows and obvious historical naming variants are excluded. |
| Debre Berhan University | Official college pages: https://www.dbu.edu.et/colleges/cssh/; https://www.dbu.edu.et/colleges/canr/canr_dean_message; https://www.dbu.edu.et/colleges/cncs/index; https://www.dbu.edu.et/colleges/coc/; https://www.dbu.edu.et/colleges/cobe/cobe_department_programs?deptid=32; plus the published postgraduate catalogue PDF | Programs transcribed from current college pages and the university's published postgraduate catalogue. Coverage varies by college and qualification level. |
| Oda Bultum University | Official college pages: https://obu.edu.et/?page_id=3009; https://obu.edu.et/?page_id=3015; https://obu.edu.et/?page_id=2549; https://obu.edu.et/?page_id=2642; https://obu.edu.et/?page_id=2647; https://obu.edu.et/?page_id=2636; https://obu.edu.et/?page_id=2945; https://obu.edu.et/?page_id=2627 | Programs explicitly enumerated on the accessible college/institute pages. The university-wide published total is not treated as evidence that this selected list is complete. |
| Salale University | Official college/department pages: https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/bsc-programs.php; https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/chemistry.php; https://slu.edu.et/SLU_WEB/schools/school-of-law/; https://slu.edu.et/SLU_WEB/colleges/agricultural-and-natural-resource/background.php; https://slu.edu.et/SLU_WEB/colleges/social-science-and-humanities/history-and-heritage-management.php | Selected programs explicitly enumerated by the colleges/departments. The Academic Programs Directorate reports 43 undergraduate and 33 postgraduate programs; this seeder currently represents only the entries verified on the listed pages. |

## Known limitations and data rules

1. University websites do not publish a single consistent, dated catalogue. A program appearing on a university page is evidence that the institution lists it, but not always proof that it is accepting students in the current intake.
2. The AAU page labels 68 entries as programs. Two are freshman streams; keep that distinction visible in the application rather than presenting them as named majors.
3. AASTU's Registrar lists Industrial Management and Construction Management under its MBA. These are specializations, not independent bachelor's programs.
4. AMU's program information is spread across college/faculty pages with mixed publication dates. Its catalogue needs Registrar confirmation before it can be marked complete/current.
5. BDU's Registrar postgraduate page is supplemented by the 2025 all-programs PDF and current CDE extension, distance and summer pages. The undergraduate additions are a source-backed selection, not a complete regular-intake catalogue. The 2025 PDF groups Tourism and Hotel Management together, while the College of Business and Economics page describes separate Tourism Management and Hotel Management offerings; the seeder follows the college's separate program names and documents this source discrepancy. Delivery modes are populated only where the official page explicitly lists them. The College of Business and Economics page states that its seven undergraduate programs are delivered in regular, extension, summer and distance modes.
6. Duration is populated only where the official source explicitly states it. No delivery mode, campus, admission requirement or current-intake status is inferred.
7. A specialization/stream should not be split into a separate program unless the university presents it as a separately named offering. Where the current data model requires a distinction, the degree-level values `Doctoral Professional` and `Subspecialty` are supported explicitly.
8. The second batch adds six database-matched universities. Jimma, Dilla, Debre Berhan, Oda Bultum and Salale pages have uneven publication dates and different levels of detail. Their entries are source-backed selections, not a guarantee that every active program or current intake is represented. Dilla's portal contains repeated regular/weekend/summer variants and malformed rows; only normalized degree names are seeded. Oda Bultum and Salale publish aggregate program totals, but aggregate totals are not used to invent missing program names.

## Required next step before production cleanup

The current seeder is intentionally non-destructive. Before cleaning production data, prepare a per-university reconciliation file containing:
- exact source program name and degree level;
- source URL and date reviewed;
- institution unit (college/institute/school);
- whether the source confirms a current intake;
- exact legacy rows to retain, rename, deactivate or merge.

Review that file before applying any destructive or deactivation operation. Never delete records merely because they are absent from an incomplete university webpage.
