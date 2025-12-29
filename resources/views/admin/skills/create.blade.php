<form action="/admin/skills" method="POST">
    @csrf
    <input name="name" placeholder="Skill">
    <input type="text" name="level" placeholder="Level">
    <button>Simpan</button>
</form>