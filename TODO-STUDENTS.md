
# Agregar Alumnos a Cursos TODO

**Status: Starting**

Steps:
- [ ] 1. Update Subject model: belongsToMany User with pivot role
- [ ] 2. Update User model: belongsToMany Subject
- [ ] 3. DemoDataSeeder: 4+ cursos demo (Matemáticas, Física, Programación, Álgebra)
- [ ] 4. SubjectDetailController: addStudent(Request) search email → attach
- [ ] 5. routes: POST subjects/{id}/students
- [ ] 6. subject/show.blade.php: form "Agregar Alumno" email search + list alumnos
- [ ] 7. php artisan db:seed --class=DemoDataSeeder

