<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Enriches every existing university/college directory record without
 * creating duplicate institutions or replacing administrator-entered data.
 *
 * Run with:
 *   php artisan migrate
 *   php artisan db:seed --class=UniversitiesProfilesSeeder
 *
 * Branded SVG covers are explicitly fallback artwork, not institutional
 * photographs or official logos. Existing official media is never replaced.
 */
class UniversitiesProfilesSeeder extends Seeder
{
    public function run(): void
    {
        $universities = University::query()->orderBy('id')->get();

        foreach ($universities as $university) {
            $dirty = false;

            if (blank($university->slug) && filled($university->name_en)) {
                $baseSlug = Str::slug($university->name_en) ?: 'institution';
                $candidate = $baseSlug;
                $suffix = 1;

                while (University::query()
                    ->where('slug', $candidate)
                    ->where('id', '!=', $university->id)
                    ->exists()) {
                    $candidate = $baseSlug . '-' . $university->id . '-' . $suffix;
                    $suffix++;
                }

                $university->slug = $candidate;
                $dirty = true;
            }

            $this->ensureFallbackBanner($university, $dirty);
            $this->ensureFallbackLogo($university, $dirty);

            // Apply institution-specific verified details before generic fallback copy.
            if ($this->isAdamaGeneralHospitalMedicalCollege($university)) {
                $dirty = $this->enrichAdamaGeneralHospital($university) || $dirty;
            }

            $dirty = $this->ensureBaselineDirectoryProfile($university) || $dirty;

            if ($dirty) {
                $university->save();
            }
        }

        $this->command?->info('University profiles processed: ' . $universities->count());
        $this->command?->info('Existing institution records and official media were preserved.');
    }

    /**
     * Fill safe, useful directory copy for every existing record. This is
     * deliberately not presented as institution-verified academic detail.
     * Institution-specific facts are added only from cited official sources.
     */
    private function ensureBaselineDirectoryProfile(University $university): bool
    {
        if (blank($university->name_en)) {
            return false;
        }

        $changed = false;
        $name = trim((string) $university->name_en);
        $city = trim((string) ($university->city ?? ''));
        $region = trim((string) ($university->region ?? ''));
        $type = ucfirst(strtolower((string) ($university->institution_type ?? 'Higher education')));
        $location = implode(', ', array_filter([$city, $region, 'Ethiopia']));

        if (blank($university->description)) {
            $university->description = $name . ' is listed in the Ofijan higher-education directory as a ' .
                strtolower($type) . ' institution' .
                ($location !== '' ? ' in ' . $location : ' in Ethiopia') .
                '. This page brings together the institution details currently available in the directory, including its location, contact channels, campus information and academic programs where those records have been supplied. Program availability, admission requirements, tuition fees, application dates and accreditation status can change; applicants should confirm these details directly with the institution before applying.';
            $changed = true;
        }

        if (blank($university->general_notes)) {
            $university->general_notes = 'Directory completeness note: this profile is generated from the institution record currently held by Ofijan. Fields not independently verified from an official institutional source are intentionally not guessed. Contact the institution to confirm current programs, admission requirements, tuition, application deadlines and accreditation.';
            $changed = true;
        }

        if (blank($university->profile_sources)) {
            $university->profile_sources = [
                [
                    'label' => 'Ethiopian Ministry of Education — university directory',
                    'url' => 'https://moe.gov.et/about/sector-institutions/universities',
                    'supports' => ['national university directory reference'],
                    'note' => 'Directory-level reference only; it does not verify every profile field.',
                ],
                [
                    'label' => 'Ofijan institution record',
                    'url' => 'https://ofijan.com/student/universities/' . ($university->slug ?: ''),
                    'supports' => ['institution record maintained by Ofijan'],
                ],
            ];
            $changed = true;
        }

        return $changed;
    }

    private function isAdamaGeneralHospitalMedicalCollege(University $university): bool
    {
        $name = Str::lower((string) ($university->name_en ?? ''));
        $slug = Str::lower((string) ($university->slug ?? ''));

        return Str::contains($name, 'adama general hospital')
            || $slug === 'adama-general-hospital-medical-college';
    }

    private function enrichAdamaGeneralHospital(University $university): bool
    {
        $changed = false;

        // Content below is grounded in the institution's own published pages.
        // Do not add a founding year: public reference records disagree.
        $verified = [
            'short_name' => 'AGHMC',
            'description' => 'Adama General Hospital & Medical College (AGHMC) is a private teaching hospital and medical college in Adama town, Oromia Region, Ethiopia, approximately 100 km from Addis Ababa. The institution combines healthcare delivery with medical education and research. Its published institutional information describes first-degree medicine and paramedical education alongside outpatient and inpatient care. The hospital reports clinical and diagnostic services that include emergency and intensive care, radiology, laboratory and pathology services, surgery, cardiology, gastroenterology, nephrology, ophthalmology, ENT, urology, hematology-oncology and physiotherapy. Students researching the institution should confirm current academic programs, admission requirements, accreditation details, tuition and application dates directly with the Registrar, because these can change and are not fully specified on the public institutional pages.',
            'mission' => 'Our mission is to provide high quality, timely and efficient health services with care, compassion, integrity and contribute to the advancement of health education and research capabilities in Ethiopia and beyond.',
            'vision' => 'We aspire to be the leading, most progressive, innovative, multi-disciplinary health service provider and research center in Ethiopia and further in Africa.',
            'city' => 'Adama',
            'region' => 'Oromia Region',
            'address' => 'Adama General Hospital, Adama town, Oromia Region, Ethiopia',
            'official_website' => 'https://adamageneralhospital.com/',
            'email' => 'Registrar@adamageneralhospital.com',
            'phone' => '0911491881',
            'institution_type' => 'Private',
            'general_notes' => 'Institutional profile compiled from the official AGHMC website. The institution describes itself as a private teaching hospital and medical college. Additional published contact line: +251 22 112 6556. Confirm current program availability, admissions, tuition, accreditation and application deadlines with the Registrar before making an application decision. A founding year is intentionally not stated because third-party reference records are inconsistent.',
        ];

        foreach ($verified as $field => $value) {
            if (blank($university->{$field})) {
                $university->{$field} = $value;
                $changed = true;
            }
        }

        if (blank($university->profile_sources)) {
            $university->profile_sources = [
                [
                    'label' => 'Official AGHMC About Us',
                    'url' => 'https://www.adamageneralhospital.com/about-us/',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['institution type', 'location', 'education', 'services', 'mission', 'vision'],
                ],
                [
                    'label' => 'Official AGHMC Contact',
                    'url' => 'https://www.adamageneralhospital.com/contact-us/',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['address', 'email', 'telephone'],
                ],
                [
                    'label' => 'Official AGHMC FAQ',
                    'url' => 'https://adamageneralhospital.com/faq/',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['location', 'distance from Addis Ababa', 'emergency services', 'medical education'],
                ],
                [
                    'label' => 'Official AGHMC Services',
                    'url' => 'https://adamageneralhospital.com/services/',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['clinical service lines'],
                ],
                [
                    'label' => 'World Higher Education Database',
                    'url' => 'https://whed.net/institutions/IAU-024631',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['independent institutional reference'],
                    'note' => 'Third-party record; its founding-year and programme details should be rechecked against the institution.',
                ],
                [
                    'label' => 'World Directory of Medical Schools',
                    'url' => 'https://search.wdoms.org/home/SchoolDetail/F0005423',
                    'accessed_at' => '2026-12-24',
                    'supports' => ['medical-school reference'],
                    'note' => 'Reference records contain discrepancies; no founding year, accreditation claim or admissions claim is inferred from them.',
                ],
            ];
            $changed = true;
        }

        if (blank($university->profile_verified_at)) {
            $university->profile_verified_at = now();
            $changed = true;
        }

        return $changed;
    }

    private function ensureFallbackBanner(University $university, bool &$dirty): void
    {
        if (filled($university->cover_image) || blank($university->name_en)) {
            return;
        }

        $slug = Str::slug($university->slug ?: $university->name_en);
        if ($slug === '') {
            $slug = 'institution-' . $university->id;
        }

        $relativePath = 'universities/banners/' . $slug . '.svg';
        $disk = Storage::disk('public');

        if (!$disk->exists($relativePath)) {
            $name = htmlspecialchars((string) $university->name_en, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $nameLines = array_slice(explode("\\n", wordwrap((string) $university->name_en, 36, "\\n", false)), 0, 3);
            $nameMarkup = '';
            foreach ($nameLines as $index => $line) {
                $safeLine = htmlspecialchars($line, ENT_QUOTES | ENT_XML1, 'UTF-8');
                $dy = $index === 0 ? '0' : '1.05em';
                $nameMarkup .= '<tspan x="104" dy="' . $dy . '">' . $safeLine . '</tspan>';
            }
            $monogram = htmlspecialchars($this->monogram((string) $university->name_en), ENT_QUOTES | ENT_XML1, 'UTF-8');
            $location = htmlspecialchars(implode(', ', array_filter([
                $university->city,
                $university->region,
                'Ethiopia',
            ])), ENT_QUOTES | ENT_XML1, 'UTF-8');

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1600" height="640" viewBox="0 0 1600 640" role="img" aria-labelledby="title desc">
  <title id="title">{$name} — Ofijan institution profile</title>
  <desc id="desc">Branded profile banner for {$name}. This is illustrative artwork, not an official campus photograph or institutional logo.</desc>
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#30256f"/>
      <stop offset="0.58" stop-color="#594fb6"/>
      <stop offset="1" stop-color="#9588ed"/>
    </linearGradient>
    <pattern id="grid" width="64" height="64" patternUnits="userSpaceOnUse">
      <path d="M64 0H0V64" fill="none" stroke="#fff" stroke-opacity=".08" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="1600" height="640" fill="url(#bg)"/>
  <rect width="1600" height="640" fill="url(#grid)"/>
  <circle cx="1320" cy="120" r="290" fill="#fff" opacity=".06"/>
  <circle cx="1480" cy="570" r="360" fill="#f5c84c" opacity=".12"/>
  <path d="M0 520C280 430 430 690 760 560s530-150 840-60v140H0Z" fill="#211958" opacity=".25"/>
  <rect x="104" y="120" width="128" height="128" rx="30" fill="#fff" fill-opacity=".14" stroke="#fff" stroke-opacity=".3"/>
  <text x="168" y="202" text-anchor="middle" font-family="Arial,sans-serif" font-size="48" font-weight="700" fill="#fff">{$monogram}</text>
  <text x="104" y="292" font-family="Arial,sans-serif" font-size="48" font-weight="700" fill="#fff">{$nameMarkup}</text>
  <text x="106" y="462" font-family="Arial,sans-serif" font-size="26" fill="#eeeaff">{$location}</text>
  <rect x="106" y="510" width="220" height="5" rx="3" fill="#f5c84c"/>
  <text x="106" y="570" font-family="Arial,sans-serif" font-size="22" letter-spacing="4" fill="#fff" fill-opacity=".78">OFIJAN INSTITUTION PROFILE</text>
</svg>
SVG;

            $disk->put($relativePath, $svg);
        }

        $university->cover_image = $disk->url($relativePath);
        $dirty = true;
    }

    /**
     * Create a branded monogram logo only when the institution has no logo.
     * This is an Ofijan placeholder, never represented as an official logo.
     */
    private function ensureFallbackLogo(University $university, bool &$dirty): void
    {
        if (filled($university->logo) || blank($university->name_en)) {
            return;
        }

        $slug = Str::slug($university->slug ?: $university->name_en);
        if ($slug === '') {
            $slug = 'institution-' . $university->id;
        }

        $relativePath = 'universities/logos/' . $slug . '.svg';
        $disk = Storage::disk('public');

        if (!$disk->exists($relativePath)) {
            $monogram = htmlspecialchars($this->monogram((string) $university->name_en), ENT_QUOTES | ENT_XML1, 'UTF-8');
            $name = htmlspecialchars((string) $university->name_en, ENT_QUOTES | ENT_XML1, 'UTF-8');

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512" role="img" aria-labelledby="title desc">
  <title id="title">{$name} — Ofijan placeholder mark</title>
  <desc id="desc">Illustrative Ofijan monogram placeholder. This is not the institution's official logo.</desc>
  <defs>
    <linearGradient id="logo-bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#30256f"/>
      <stop offset="1" stop-color="#776bd1"/>
    </linearGradient>
  </defs>
  <rect x="12" y="12" width="488" height="488" rx="112" fill="url(#logo-bg)"/>
  <circle cx="256" cy="256" r="174" fill="none" stroke="#fff" stroke-opacity=".22" stroke-width="3"/>
  <text x="256" y="286" text-anchor="middle" dominant-baseline="middle" font-family="Arial,sans-serif" font-size="112" font-weight="700" fill="#fff">{$monogram}</text>
  <path d="M176 390h160" stroke="#f5c84c" stroke-width="10" stroke-linecap="round"/>
</svg>
SVG;

            $disk->put($relativePath, $svg);
        }

        $university->logo = $disk->url($relativePath);
        $dirty = true;
    }

    private function monogram(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $skip = ['of', 'and', 'the', 'college', 'university'];
        $letters = [];

        foreach ($words as $word) {
            if ($word === '' || in_array(Str::lower($word), $skip, true)) {
                continue;
            }
            $letters[] = Str::upper(Str::substr($word, 0, 1));
        }

        return implode('', array_slice($letters, 0, 4)) ?: 'ET';
    }
}
