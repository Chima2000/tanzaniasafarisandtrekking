@php
    $members = array_values($value ?: []);
    if ($members === []) {
        $members = app(\App\Support\AboutPageContent::class)->defaultMembers();
    }
@endphp

<div
    class="cms-team-members"
    data-cms-team-members
    data-cms-section="{{ $sectionId }}"
>
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h5 class="mb-1">{{ $field['label'] }}</h5>
            <p class="text-muted small mb-0">Add, reorder, or remove people. The public card photo and Read more popup use these details.</p>
        </div>
        <button type="button" class="btn btn-sm btn-primary" data-team-member-add>Add member</button>
    </div>

    <div data-team-members-list>
        @foreach ($members as $index => $member)
            @include('admin.pages._team_member_item', [
                'index' => $index,
                'member' => $member,
                'sectionId' => $sectionId,
            ])
        @endforeach
    </div>

    <template data-team-member-template>
        @include('admin.pages._team_member_item', [
            'index' => '__INDEX__',
            'member' => [
                'name' => '',
                'role' => '',
                'photo' => '',
                'position' => '50% 35%',
                'bio' => '',
            ],
            'sectionId' => $sectionId,
        ])
    </template>
</div>
