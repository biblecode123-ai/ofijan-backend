# University programs seeder

The source-backed starter catalogue is maintained in
`database/seeders/UniversityProgramsSeeder.php`.

Run it after the university and university-program migrations have been applied:

```bash
php artisan db:seed --class=UniversityProgramsSeeder
```

## Safety behavior

- Matches existing institutions by their exact database slug.
- Does not create new university records.
- Matches a program by university, case-insensitive program name, and degree level.
- Creates missing programs and updates verified non-empty descriptive fields.
- Preserves existing program IDs.
- Preserves CMS `is_active` status and `sort_order` for existing programs.
- Does not delete programs missing from the source catalogue.
- Does not invent campus assignments, admission requirements, or study modes.
- Reports catalogue slugs that are not present in the database.

This seeder is deliberately **not** implemented through
`UniversityImportService::syncPrograms()`: that service replaces a submitted
list and deletes programs omitted from that list. That behavior is useful for
an explicit CMS replacement operation but is unsafe for an additive research
seeder.

## Source coverage

The first research batch includes official program pages for:

| Institution | Source |
|---|---|
| Addis Ababa University | https://admission.aau.edu.et/UndergraduateProgramsOnly |
| Addis Ababa Science & Technology University | https://www.aastu.edu.et/registrar/ |
| Haramaya University | https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/ |
| Arba Minch University | https://www.amu.edu.et/en/academic-programs and the university's faculty/college program pages |
| Bahir Dar University (postgraduate batch) | https://bdu.edu.et/registrar/node/154 |

The source pages have different publication dates and coverage. The Addis Ababa
University admissions page advertises 68 undergraduate programs; the current
dataset transcribes only the programs captured in this first source review, so
it must not be treated as the complete 68-program list yet. The Arba Minch
catalogue is a conservative subset from current faculty/college pages. Adama
Science and Technology University is intentionally not included yet because
the accessible university program catalogue is dated 2017; it needs a current
registrar/admissions source before its offerings are marked active.

The Bahir Dar entry transcribes postgraduate programs grouped by the college,
institute, or school shown by the Main Registrar. It intentionally excludes
subspecialty entries because the current `UniversityProgram` degree-level
vocabulary has no subspecialty value. It also excludes the Doctor of Nursing
Practice entry because the current degree-level vocabulary has no DNP/doctoral-
professional value distinct from PhD.

The catalogue is therefore a **verified first batch**, not a claim that every
program at these institutions or every institution in Ofijan has been covered.

Before describing the database as complete, research and add the remaining
institutions from the live `universities` table, verify current offerings with
each institution, and reconcile the result with its Registrar/Admissions
office. Do not infer postgraduate programs, delivery modes, durations, or
campuses from the name of a department.
