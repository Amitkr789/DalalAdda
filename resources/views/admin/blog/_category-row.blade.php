<tr id="cat-row-{{ $cat->id }}" data-cat='@json($cat)'>
    <td>{{ $cat->name }}</td>
    <td>{{ $cat->slug }}</td>
    <td>{{ $cat->posts_count }}</td>
    <td>
        @if($cat->status)<span class="status-pill on">Active</span>@else<span class="status-pill off">Inactive</span>@endif
    </td>
    <td style="display:flex;gap:6px;">
        <button type="button" class="icon-btn dark editCatBtn" data-id="{{ $cat->id }}"><i class="ti ti-pencil"></i></button>
        <button type="button" class="icon-btn danger deleteCatBtn" data-id="{{ $cat->id }}"><i class="ti ti-trash"></i></button>
    </td>
</tr>
