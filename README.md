Little Shelter 🐾
Aplicación web de un refugio de mascotas, construida con Laravel como proyecto de aprendizaje de relaciones uno-a-muchos con Eloquent.

Funcionalidades
Listado público de mascotas en adopción, con detalle de cada una
Filtro por especie y páginas por especie con URL legible (/especies/perros)
Administración protegida con login: CRUD de especies y de mascotas
Asignación de especie a cada mascota, validada contra la base de datos
Toggle de adopción: las mascotas adoptadas dejan de aparecer en el público
Imagen opcional por mascota
Regla de borrado: una especie con mascotas no se puede eliminar
Conceptos practicados
Relaciones hasMany / belongsTo, claves foráneas con constrained() y restrictOnDelete, carga anticipada con with() y withCount(), consultas relacionadas con whereHas(), validación con exists, Route Model Binding con slug, Route::resource, autenticación con middleware y componentes Blade.