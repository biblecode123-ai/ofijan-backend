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
| Adama Science and Technology University | https://www.astu.edu.et/index.php/24-academics |
| Haramaya University | https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/ |
| Arba Minch University | https://www.amu.edu.et/en/programs |

The source pages have different publication dates and coverage. In particular,
some pages list undergraduate programs only, and the Arba Minch catalogue is a
conservative subset drawn from the university's published program pages. The
catalogue is therefore a **verified first batch**, not a claim that every
program at these institutions or every institution in Ofijan has been covered.

Before describing the database as complete, research and add the remaining
institutions from the live `universities` table, verify current offerings with
each institution, and reconcile the result with its Registrar/Admissions
office. Do not infer postgraduate programs, delivery modes, durations, or
campuses from the name of a department.
