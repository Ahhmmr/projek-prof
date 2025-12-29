<form action="/admin/skills/{{$skill->id}}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{$skill->name}}">
    <input type="text" name="level" value="{{$skill->level}}">
    <button>Update</button>
</form>