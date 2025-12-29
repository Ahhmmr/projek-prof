<a href="/admin/skills/create">Tambah</a>

@foreach($skills as $skill)
<p>
    {{$skill->name}} - {{$skill->level}}
    <a href="/admin?skills/{{$skill->id}}/edit">Edit</a>
    <form action="/admin/skills/{{$skill->id}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
    </form>
</p>
@endforeach