<?php

namespace App\Services\Creative;

use App\Models\CreativeInstance;
use App\Models\CreativeTemplate;
use App\Models\CreativeTemplateVersion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TemplateService
{
    public function __construct(
        protected ImageEditorService $imageEditor,
        protected VideoEditorService $videoEditor
    ) {}

    public function createTemplate(array $data): CreativeTemplate
    {
        return DB::transaction(function () use ($data) {
            $template = CreativeTemplate::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'platform' => $data['platform'] ?? null,
                'ad_format' => $data['ad_format'] ?? null,
                'thumbnail' => $data['thumbnail'] ?? null,
                'settings' => $data['settings'] ?? [],
                'variables' => $data['variables'] ?? [],
                'team_id' => $data['team_id'],
                'created_by' => $data['created_by'],
            ]);

            $template->versions()->create([
                'version' => 1,
                'content' => $data['content'],
                'changes' => ['Initial version'],
                'created_by' => $data['created_by'],
            ]);

            return $template;
        });
    }

    public function updateTemplate(CreativeTemplate $template, array $data): CreativeTemplate
    {
        return DB::transaction(function () use ($template, $data) {
            $template->update([
                'name' => $data['name'] ?? $template->name,
                'description' => $data['description'] ?? $template->description,
                'platform' => $data['platform'] ?? $template->platform,
                'ad_format' => $data['ad_format'] ?? $template->ad_format,
                'thumbnail' => $data['thumbnail'] ?? $template->thumbnail,
                'settings' => $data['settings'] ?? $template->settings,
                'variables' => $data['variables'] ?? $template->variables,
            ]);

            if (isset($data['content'])) {
                $latestVersion = $template->versions()->latest()->first();
                $template->versions()->create([
                    'version' => $latestVersion->version + 1,
                    'content' => $data['content'],
                    'changes' => $data['changes'] ?? ['Updated template'],
                    'created_by' => $data['created_by'],
                ]);
            }

            return $template;
        });
    }

    public function createInstance(CreativeTemplate $template, array $data): CreativeInstance
    {
        $instance = CreativeInstance::create([
            'template_id' => $template->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'variables' => $data['variables'],
            'created_by' => $data['created_by'],
            'team_id' => $data['team_id'],
        ]);

        $output = $this->renderTemplate($template, $data['variables']);
        $instance->update(['output' => $output]);

        return $instance;
    }

    public function renderTemplate(CreativeTemplate $template, array $variables): array
    {
        $latestVersion = $template->versions()->latest()->first();
        $content = $latestVersion->content;

        return match ($template->type) {
            'image' => $this->renderImageTemplate($content, $variables),
            'video' => $this->renderVideoTemplate($content, $variables),
            default => throw new \InvalidArgumentException("Unsupported template type: {$template->type}"),
        };
    }

    protected function renderImageTemplate(array $content, array $variables): array
    {
        $processedContent = $this->processTemplateContent($content, $variables);
        
        $filename = $this->imageEditor->createImage($processedContent);
        
        return [
            'type' => 'image',
            'filename' => $filename,
        ];
    }

    protected function renderVideoTemplate(array $content, array $variables): array
    {
        $processedContent = $this->processTemplateContent($content, $variables);
        
        $filename = $this->videoEditor->createVideo($processedContent);
        
        return [
            'type' => 'video',
            'filename' => $filename,
        ];
    }

    protected function processTemplateContent(array $content, array $variables): array
    {
        $processed = json_encode($content);
        
        foreach ($variables as $key => $value) {
            $processed = str_replace("{{$key}}", $value, $processed);
        }
        
        return json_decode($processed, true);
    }

    public function duplicateTemplate(CreativeTemplate $template, array $data): CreativeTemplate
    {
        $latestVersion = $template->versions()->latest()->first();

        return $this->createTemplate([
            'name' => $data['name'] ?? $template->name . ' (Copy)',
            'description' => $data['description'] ?? $template->description,
            'type' => $template->type,
            'platform' => $template->platform,
            'ad_format' => $template->ad_format,
            'thumbnail' => $template->thumbnail,
            'settings' => $template->settings,
            'variables' => $template->variables,
            'content' => $latestVersion->content,
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
        ]);
    }
}
