@php
    $member = array_merge([
        'name' => '',
        'role' => '',
        'photo' => '',
        'position' => '50% 35%',
        'bio' => '',
    ], is_array($member ?? null) ? $member : []);
    $prefix = "content[team_members][{$index}]";
    $idPrefix = 'team_member_'.$index;
    $position = \App\Support\CmsMedia::positionParts($member['position'] ?? null);
@endphp

<div class="card border mb-3 cms-team-member" data-team-member data-cms-section="{{ $sectionId }}">
    <div class="card-header d-flex align-items-center justify-content-between gap-2 py-2">
        <strong class="small mb-0">Member <span data-team-member-number>{{ is_numeric($index) ? ((int) $index + 1) : '#' }}</span></strong>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-team-member-up title="Move up">↑</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-team-member-down title="Move down">↓</button>
            <button type="button" class="btn btn-sm btn-outline-danger" data-team-member-remove>Remove</button>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="{{ $idPrefix }}_name">Name</label>
                <input type="text" class="form-control" id="{{ $idPrefix }}_name" name="{{ $prefix }}[name]" value="{{ $member['name'] }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="{{ $idPrefix }}_role">Position</label>
                <input type="text" class="form-control" id="{{ $idPrefix }}_role" name="{{ $prefix }}[role]" value="{{ $member['role'] }}">
            </div>
            <div class="col-12">
                <label class="form-label" for="{{ $idPrefix }}_media">Photo</label>
                <div class="input-group">
                    <input
                        type="text"
                        class="form-control cms-image-url"
                        id="{{ $idPrefix }}_media"
                        name="{{ $prefix }}[photo]"
                        value="{{ $member['photo'] }}"
                        placeholder="/images/team/... or upload"
                    >
                    <button type="button" class="btn btn-outline-secondary" data-media-library-pick data-target="#{{ $idPrefix }}_media" data-title="Choose photo">Library</button>
                    <label class="btn btn-outline-secondary mb-0">
                        Upload
                        <input type="file" class="d-none cms-image-upload" accept="image/*" data-target="#{{ $idPrefix }}_media">
                    </label>
                </div>
                <div class="cms-image-preview rounded border bg-light overflow-hidden mt-2 {{ $member['photo'] === '' ? 'd-none' : '' }}" style="height: 140px;">
                    <img src="{{ $member['photo'] }}" alt="" class="w-100 h-100" style="object-fit: cover; object-position: {{ $member['position'] }};" data-preview-for="{{ $idPrefix }}_media">
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Photo crop</label>
                <input type="hidden" class="cms-position-value" id="{{ $idPrefix }}_position" name="{{ $prefix }}[position]" value="{{ $member['position'] ?: '50% 35%' }}">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1" for="{{ $idPrefix }}_x">Horizontal</label>
                        <input type="range" class="form-range cms-position-x" id="{{ $idPrefix }}_x" min="0" max="100" value="{{ $position['x'] }}" data-target="#{{ $idPrefix }}_position">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1" for="{{ $idPrefix }}_y">Vertical</label>
                        <input type="range" class="form-range cms-position-y" id="{{ $idPrefix }}_y" min="0" max="100" value="{{ $position['y'] }}" data-target="#{{ $idPrefix }}_position">
                    </div>
                </div>
                <div class="small text-muted mt-1" data-label-for="{{ $idPrefix }}_position">{{ $member['position'] ?: '50% 35%' }}</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="{{ $idPrefix }}_bio">Description</label>
                <textarea class="form-control" id="{{ $idPrefix }}_bio" name="{{ $prefix }}[bio]" rows="6">{{ $member['bio'] }}</textarea>
                <div class="form-text">Separate paragraphs with a blank line. This text opens in the Read more popup.</div>
            </div>
        </div>
    </div>
</div>
