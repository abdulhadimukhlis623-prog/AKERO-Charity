<tbody>

@forelse($procurements as $p)

<tr>

<td>{{ $p->reference }}</td>

<td>
<strong>{{ $p->title }}</strong>
<p class="small text-muted">
{{ Str::limit($p->description,120) }}
</p>
</td>

<td>
<span class="badge bg-info">
{{ $p->type }}
</span>
</td>

<td>{{ $p->publish_date->format('M d, Y') }}</td>

<td>{{ $p->closing_date->format('M d, Y') }}</td>

<td>

@if($p->computed_status == 'Open')
<span class="badge bg-success">Open</span>
@else
<span class="badge bg-danger">Closed</span>
@endif

</td>

<td>

@if($p->pdf_file)

<a href="{{ asset('storage/'.$p->pdf_file) }}" 
target="_blank"
class="download-btn">

<i class="bi bi-download"></i>

</a>

@endif

</td>

</tr>

@empty

<tr>
<td colspan="7" class="text-center py-4 text-muted">
No results found
</td>
</tr>

@endforelse

</tbody>