@php
    $assetUrl = fn (?string $path) => \App\Services\CmsService::assetUrl($path);
    $imgUrl = $assetUrl($section->image_path ?? null);
    $mobUrl = $assetUrl($section->mobile_image_path ?? null);
    $secUrl = $assetUrl($section->secondary_image_path ?? null);
    $vidUrl = $assetUrl($section->video_path ?? null);
    $items = is_array($section->items) ? $section->items : [];
    $settings = is_array($section->settings) ? $section->settings : [];
@endphp

<div class="border rounded-3 p-3 bg-white">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
        <div>
            <span class="badge bg-warning-subtle text-dark border me-1">{{ $page->name }}</span>
            <strong>{{ $section->name }}</strong>
            <code class="small ms-2 text-muted">{{ $section->section_key }}</code>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $section->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $section->is_active ? 'Published / Visible' : 'Disabled / Hidden' }}
            </span>
            <span class="badge bg-light text-dark border">Order #{{ $section->sort_order }}</span>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-md-7">
            @if(!empty($section->eyebrow))
                <div class="text-uppercase fw-bold small mb-1" style="color:#E87500;letter-spacing:.08em;">{{ $section->eyebrow }}</div>
            @endif

            @if(!empty($section->title))
                <h5 class="fw-bold mb-1" style="color:#211A16;">{{ $section->title }}</h5>
            @endif

            @if(!empty($section->subtitle))
                <div class="fw-semibold text-muted small mb-2">{{ $section->subtitle }}</div>
            @endif

            @if(!empty($section->description))
                <p class="small text-secondary mb-3" style="white-space:pre-line;">{{ \Illuminate\Support\Str::limit($section->description, 260) }}</p>
            @endif

            @if(!empty($section->button_text) || !empty($section->secondary_button_text))
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if(!empty($section->button_text))
                        <span class="btn btn-sm btn-jisa disabled">{{ $section->button_text }}
                            @if(!empty($section->button_url))
                                <small class="opacity-75 ms-1">({{ $section->button_url }})</small>
                            @endif
                        </span>
                    @endif
                    @if(!empty($section->secondary_button_text))
                        <span class="btn btn-sm btn-outline-dark disabled">{{ $section->secondary_button_text }}
                            @if(!empty($section->secondary_button_url))
                                <small class="opacity-75 ms-1">({{ $section->secondary_button_url }})</small>
                            @endif
                        </span>
                    @endif
                </div>
            @endif

            @if(!empty($settings))
                <div class="small mb-2">
                    <div class="fw-semibold text-muted mb-1">Section Options:</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($settings as $k => $v)
                            @if(is_scalar($v) && (string)$v !== '')
                                <span class="badge bg-light text-dark border fw-normal">{{ $k }}: <strong>{{ \Illuminate\Support\Str::limit((string)$v, 40) }}</strong></span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($items))
                <div class="small">
                    <div class="fw-semibold text-muted mb-1">Structured Items:</div>
                    @if($section->section_key === 'about_jisa')
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-warning-subtle text-dark border">{{ $items['staff_count'] ?? '150+' }} {{ $items['staff_label'] ?? 'Staff Members' }}</span>
                            <span class="badge bg-warning-subtle text-dark border">{{ $items['experience_count'] ?? '21+' }} {{ $items['experience_label'] ?? 'Years Experience' }}</span>
                            <span class="badge bg-light text-dark border">{{ count($items['strip'] ?? []) }} Strip Cards</span>
                        </div>
                    @elseif($section->section_key === 'global_footer')
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-light text-dark border">{{ count($items['useful_links'] ?? []) }} Useful Links</span>
                            <span class="badge bg-light text-dark border">{{ count($items['category_links'] ?? []) }} Category Links</span>
                            <span class="badge bg-light text-dark border">{{ count($items['social_links'] ?? []) }} Social Links</span>
                        </div>
                    @else
                        <span class="badge bg-light text-dark border">{{ count($items) }} items configured</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-md-5">
            <div class="row g-2">
                @if($imgUrl)
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="{{ $imgUrl }}" alt="{{ $section->image_alt ?? $section->title }}" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Desktop Image</div>
                        </div>
                    </div>
                @endif
                @if($mobUrl)
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="{{ $mobUrl }}" alt="Mobile preview" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Mobile Image</div>
                        </div>
                    </div>
                @endif
                @if($secUrl)
                    <div class="col-6">
                        <div class="border rounded p-1 bg-light text-center">
                            <img src="{{ $secUrl }}" alt="Secondary preview" style="width:100%;height:90px;object-fit:cover;border-radius:6px;">
                            <div class="small text-muted mt-1" style="font-size:11px;">Secondary Image</div>
                        </div>
                    </div>
                @endif
                @if($vidUrl)
                    <div class="col-12">
                        <div class="border rounded p-1 bg-dark text-white text-center">
                            <video src="{{ $vidUrl }}" controls muted style="width:100%;max-height:110px;border-radius:6px;"></video>
                            <div class="small text-light mt-1" style="font-size:11px;">Section Video</div>
                        </div>
                    </div>
                @endif
                @if(!$imgUrl && !$mobUrl && !$secUrl && !$vidUrl)
                    <div class="col-12">
                        <div class="border rounded p-3 text-center text-muted small bg-light">No primary image or video set for this section.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
