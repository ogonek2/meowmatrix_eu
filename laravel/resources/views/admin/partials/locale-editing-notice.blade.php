@if(! \App\Support\CmsLocale::isBase())
    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        You are editing the <strong>{{ \App\Support\CmsLocale::label() }}</strong> version.
        Saving will not change English or other languages.
    </div>
@endif