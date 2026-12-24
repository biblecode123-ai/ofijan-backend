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
- Fills a missing college only when an official source provides the assignment; an existing non-empty college value is preserved.
- Preserves existing program IDs, CMS moderation (`is_active`), manual `sort_order` and administrator-entered admission requirements.
- Does not delete or deactivate any program omitted from a source list.
- Leaves unknown duration, study mode, admission requirements and campus unfilled.
- Treats specialty, subspecialty and professional doctorate as separate degree-level values.

**Important production limitation:** this remains an additive seeder. It will not remove the previously imported incorrect records. Do not describe the existing 464 rows as corrected merely because this revised seeder has run. A separate reviewed reconciliation is required to identify and retire inaccurate legacy rows safely.

## Official sources reviewed

| Institution | Official source(s) | Scope represented in this seeder |
|---|---|---|
| Addis Ababa University | https://admission.aau.edu.et/UndergraduateProgramsOnly; https://portal.aau.edu.et/Web/ProgramList; https://www.aau.edu.et/college/CSSAH/programs; https://etd.aau.edu.et/communities/f3ac2098-dbda-4fb6-b6a7-dc32aff4384d; https://etd.aau.edu.et/communities/d5c1aee8-3376-4872-911e-bf3d2360d647; AAU Registrar placement notice and 2023 placement guidance | The current admissions directory's 68 entries. College mappings are supplied for 66 degree programs using current AAU unit names and cross-checked against the Registrar program portal, Registrar placement guidance, college program pages and AAU repository college collections. The two freshman streams remain unassigned because they are broad placement pathways, not degree programs. |
| Addis Ababa Science & Technology University | https://www.aastu.edu.et/registrar/ | The Registrar's 13 undergraduate programs and two MBA specializations. The Registrar explicitly groups the nine engineering programs, four natural/applied science programs and two MBA specializations by college. |
| Haramaya University | https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/ and https://www.haramaya.edu.et/postgraduate/postgraduate-program/postgraduate-academic-programs/ | Undergraduate directory plus the postgraduate directory's master's, PhD, DrPH, specialty and subspecialty entries. Undergraduate college assignments follow the freshman directory's explicit college/institute groupings. |
| Arba Minch University | https://www.amu.edu.et/en/academic-programs; https://amu.edu.et/en/cssh-home; https://www.amu.edu.et/en/home-dges; https://amu.edu.et/en/awti-faculties/faculty-of-water-supply-and-environmental-engineering; https://www.amu.edu.et/en/college-of-agriculture-home; https://www.amu.edu.et/en/about-college-of-business-and-economics; https://amu.edu.et/en/about-amu; https://www.amu.edu.et/en/academics/main-menu-schools/main-menu-schools-school-of-pedagogical-and-behavioural-sciences | Programs transcribed from multiple faculty, college and campus pages. Current CSSH, Geography and Water Supply faculty pages support the newly assigned college/faculty groupings. Some older AMU pages remain undated, so the dataset is not a certified complete current intake list. |
| Bahir Dar University | https://bdu.edu.et/registrar/node/154 | Registrar's published postgraduate catalogue, including Master's, PhD, Specialty, Subspecialty and Doctor of Nursing Practice. This is not a complete undergraduate catalogue. |
| Jimma University | https://ju.edu.et/?q=list-all-programmes-jimma-university and the official Registrar postgraduate publication | Selected undergraduate and postgraduate entries across technology, natural sciences, social sciences, business, law, education and agriculture. Not a certified complete intake list. |
| Dire Dawa University | https://www.ddu.edu.et/public/uploads/attachment/attachment_20251112175336.pdf | Programs transcribed from the 2025/2026 Registrar Student Handbook, including undergraduate and graduate entries. |
| Dilla University | https://portal.du.edu.et/Web/ProgramList | Normalized degree names from the live Registrar portal. Duplicate delivery variants, unit labels, malformed rows and obvious historical naming variants are excluded. |
| Debre Berhan University | Official college pages: https://www.dbu.edu.et/colleges/cssh/; https://www.dbu.edu.et/colleges/canr/canr_dean_message; https://www.dbu.edu.et/colleges/cncs/index; https://www.dbu.edu.et/colleges/coc/; https://www.dbu.edu.et/colleges/cobe/cobe_department_programs?deptid=32; plus the published postgraduate catalogue PDF | Programs transcribed from current college pages and the university's published postgraduate catalogue. Coverage varies by college and qualification level. |
| Oda Bultum University | Official college pages: https://obu.edu.et/?page_id=3009; https://obu.edu.et/?page_id=3015; https://obu.edu.et/?page_id=2549; https://obu.edu.et/?page_id=2642; https://obu.edu.et/?page_id=2647; https://obu.edu.et/?page_id=2636; https://obu.edu.et/?page_id=2945; https://obu.edu.et/?page_id=2627 | Programs explicitly enumerated on the accessible college/institute pages. The university-wide published total is not treated as evidence that this selected list is complete. |
| Salale University | Official college/department pages: https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/bsc-programs.php; https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/chemistry.php; https://slu.edu.et/SLU_WEB/schools/school-of-law/; https://slu.edu.et/SLU_WEB/colleges/agricultural-and-natural-resource/background.php; https://slu.edu.et/SLU_WEB/colleges/social-science-and-humanities/history-and-heritage-management.php | Selected programs explicitly enumerated by the colleges/departments. The Academic Programs Directorate reports 43 undergraduate and 33 postgraduate programs; this seeder currently represents only the entries verified on the listed pages. |


### AAU undergraduate study-mode coverage

The AAU Registrar's live Academic Program List publishes study level and admission type. The seeder now fills modes only for the subset of the 68 admissions-directory entries that can be matched confidently to an undergraduate Registrar entry. The mapping intentionally excludes names whose current and 2024 variants publish different admission types, entries with blank admission types, and ambiguous Commerce/CoBE variants. These unmatched rows remain null until individually reconciled.

- Source: https://portal.aau.edu.et/Web/ProgramList
- The Registrar's `Regular` and `Extension` labels are retained. `Summer-In-Service` is intentionally excluded for now: the application model currently allows `Summer` but not `Summer-In-Service`, and this PR does not silently rename one delivery type to another.
- Existing non-empty `study_modes` values are preserved as potentially administrator-maintained data; a separate reviewed reconciliation is required to change them.
- This is partial study-mode coverage, not a claim that all 68 programs have been reconciled or that every listed program is accepting applications in the current intake.

## Known limitations and data rules

1. University websites do not publish a single consistent, dated catalogue. A program appearing on a university page is evidence that the institution lists it, but not always proof that it is accepting students in the current intake.
2. The AAU admissions page labels 68 entries as programs. Two are freshman streams; keep that distinction visible in the application rather than presenting them as named majors. The seeder maps the other 66 entries to current AAU academic units using the Registrar program portal, current college program pages, Registrar placement guidance and AAU repository college collections. Because the admissions page itself does not publish a row-by-row college key and some historical unit names differ, these mappings should receive Registrar confirmation before being treated as a certified official catalogue. The two freshman streams intentionally retain null college values.
3. AASTU's Registrar lists Industrial Management and Construction Management under its MBA. These are specializations, not independent bachelor's programs.
4. AMU's program information is spread across college/faculty pages with mixed publication dates. The new mappings follow current CSSH, Geography and Water Supply faculty pages where program names are explicit. Its catalogue still needs Registrar confirmation before it can be marked complete/current.
5. BDU's cited Registrar page is explicitly a postgraduate catalogue. Undergraduate programs must be researched from the relevant current colleges and Registrar sources before BDU can be called complete.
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
