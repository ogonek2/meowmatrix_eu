<?php

namespace App\Models\Concerns;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasTranslations
{
    public function translations(): MorphMany
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    public function translation(string $locale): ?Translation
    {
        if ($this->relationLoaded('translations')) {
            return $this->translations->firstWhere('locale', $locale);
        }

        return $this->translations()->where('locale', $locale)->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function getTranslationFields(string $locale): array
    {
        return $this->translation($locale)?->fields ?? [];
    }

    /**
     * @param  array<string, mixed>  $fields
     */
    public function saveTranslation(string $locale, array $fields): void
    {
        $row = $this->translations()->firstOrNew(['locale' => $locale]);
        $existing = is_array($row->fields) ? $row->fields : [];
        $row->fields = array_merge($existing, $fields);
        $row->save();
    }

    /**
     * Overlay translated fields onto attributes for display (does not persist).
     */
    public function applyLocale(string $locale): static
    {
        if ($locale === 'en') {
            return $this;
        }

        foreach ($this->getTranslationFields($locale) as $key => $value) {
            if (! in_array($key, $this->translatableAttributes(), true)) {
                continue;
            }
            // Keep base attribute when translation is empty (e.g. shared EN slug).
            if ($value === null || $value === '') {
                continue;
            }
            $this->setAttribute($key, $value);
        }

        return $this;
    }

    public function translated(string $attribute, ?string $locale = null, mixed $default = null): mixed
    {
        $locale = $locale ?? 'en';

        if ($locale === 'en') {
            return $this->getAttribute($attribute) ?? $default;
        }

        $fields = $this->getTranslationFields($locale);
        if (array_key_exists($attribute, $fields) && $fields[$attribute] !== null && $fields[$attribute] !== '') {
            return $fields[$attribute];
        }

        return $this->getAttribute($attribute) ?? $default;
    }

    /**
     * @return list<string>
     */
    public function translatableAttributes(): array
    {
        return property_exists($this, 'translatable')
            ? (array) $this->translatable
            : [];
    }
}