<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudyMaterial;
use App\Services\ShortNote\ShortNoteStructuredService;
use Illuminate\Http\Request;

class ShortNoteStructuredController extends BaseController
{
    protected ShortNoteStructuredService $svc;

    public function __construct(ShortNoteStructuredService $svc)
    {
        $this->svc = $svc;
    }

    public function validatePayload(Request $request)
    {
        $payload = $request->json()->all();
        if (empty($payload)) {
            $payload = $request->all();
        }
        $result = $this->svc->validate($payload);
        return $this->successResponse($result, 'Validation result');
    }

    public function import(Request $request)
    {
        $payload = $request->json()->all();
        if (empty($payload)) {
            $payload = $request->all();
        }
        $v = $this->svc->validate($payload);
        if (! empty($v['errors'])) {
            return $this->errorResponse('Validation failed', 422, ['errors' => $v['errors'], 'warnings' => $v['warnings']]);
        }
        $userId = (int) $request->user()->id;
        $existing = $request->input('study_material_id') ? (int) $request->input('study_material_id') : null;
        $res = $this->svc->import($payload, $userId, null, $existing);
        return $this->successResponse(array_merge($res, ['warnings' => $v['warnings']]), 'Imported as draft');
    }

    public function importZip(Request $request)
    {
        if (! $request->hasFile('file')) {
            return $this->errorResponse('ZIP file required', 422);
        }
        $file = $request->file('file');
        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) {
            return $this->errorResponse('Invalid ZIP archive', 422);
        }
        // size limit 25MB
        if ($file->getSize() > 25 * 1024 * 1024) {
            $zip->close();
            return $this->errorResponse('ZIP too large', 422);
        }
        $json = $zip->getFromName('notes.json');
        if ($json === false) {
            // try any .json
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (str_ends_with(strtolower($name), '.json')) { $json = $zip->getFromIndex($i); break; }
            }
        }
        if ($json === false) {
            $zip->close();
            return $this->errorResponse('notes.json missing in ZIP', 422);
        }
        $payload = json_decode($json, true);
        if (! is_array($payload)) {
            $zip->close();
            return $this->errorResponse('Invalid JSON in ZIP', 422);
        }

        // Collect images
        $imageFiles = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_contains($name, '..')) continue; // unsafe path
            $base = basename(str_replace('\\', '/', $name));
            if (preg_match('/\.(png|jpe?g|webp)$/i', $base)) {
                $content = $zip->getFromIndex($i);
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->buffer($content) ?: '';
                $imageFiles[$base] = ['size' => strlen($content), 'mime' => $mime, 'content' => $content];
            }
        }
        $zip->close();

        $v = $this->svc->validate($payload, $imageFiles);
        if (! empty($v['errors'])) {
            return $this->errorResponse('Validation failed', 422, ['errors' => $v['errors'], 'warnings' => $v['warnings']]);
        }

        // Save images to storage (optional) - store under short-notes/{material}/
        $userId = (int) $request->user()->id;
        $existing = $request->input('study_material_id') ? (int) $request->input('study_material_id') : null;
        $res = $this->svc->import($payload, $userId, $imageFiles, $existing);
        return $this->successResponse(array_merge($res, ['warnings' => $v['warnings'], 'images' => count($imageFiles)]), 'Imported as draft');
    }

    public function exportCurriculum(Request $request, $courseId)
    {
        return $this->successResponse($this->svc->exportCurriculum((int) $courseId), 'Curriculum');
    }

    public function publishSection(Request $request, $id)
    {
        $section = \App\Models\ShortNoteSection::findOrFail($id);
        $section->status = 'published';
        $section->save();
        // publish material container too
        if ($section->study_material_id) {
            $m = StudyMaterial::find($section->study_material_id);
            if ($m) { $m->status = 'published'; $m->save(); }
        }
        return $this->successResponse($section, 'Published');
    }

    public function publishAll(Request $request, $materialId)
    {
        \App\Models\ShortNoteSection::where('study_material_id', $materialId)->update(['status' => 'published']);
        $m = StudyMaterial::find($materialId);
        if ($m) { $m->status = 'published'; $m->save(); }
        return $this->successResponse(null, 'All sections published');
    }

    public function restoreVersion(Request $request, $materialId)
    {
        $version = (int) $request->input('version');
        if ($version < 1) return $this->errorResponse('version required', 422);
        // Re-publish a specific version's sections by setting them published and others archived
        \App\Models\ShortNoteSection::where('study_material_id', $materialId)->where('version', $version)->update(['status' => 'published']);
        \App\Models\ShortNoteSection::where('study_material_id', $materialId)->where('version', '!=', $version)->update(['status' => 'archived']);
        return $this->successResponse(null, 'Version restored');
    }
}
