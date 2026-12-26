@if(!empty($breadcrumbs))
<nav class="breadcrumb mb-6" aria-label="Breadcrumb">
    @foreach($breadcrumbs as $crumb)
        @if(! $loop->first)
            <span aria-hidden="true">/</span>
        @endif
        @if(!empty($crumb['url']) && ! $loop->last)
            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
        @else
            <span @if($loop->last) aria-current="page" @endif>{{ $crumb['label'] }}</span>
        @endif
    @endforeach
</nav>
@endif
