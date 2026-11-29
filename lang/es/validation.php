<?php

// Spanish validation messages for the rules this app uses.
// Missing keys fall back to English (config/app.php fallback_locale).
return [
    'boolean' => 'El campo :attribute tiene que ser sí o no.',
    'confirmed' => 'Las contraseñas no coinciden.',
    'date' => ':Attribute no es una fecha válida.',
    'email' => 'Ingresá un email válido.',
    'exists' => ':Attribute no existe.',
    'image' => ':Attribute tiene que ser una imagen.',
    'integer' => ':Attribute tiene que ser un número entero.',
    'required' => 'Completá :attribute.',
    'string' => ':Attribute tiene que ser texto.',
    'unique' => ':Attribute ya está en uso.',
    'max' => [
        'file' => ':Attribute no puede pesar más de :max KB.',
        'numeric' => ':Attribute no puede ser mayor a :max.',
        'string' => ':Attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => ':Attribute tiene que ser al menos :min.',
        'string' => ':Attribute tiene que tener al menos :min caracteres.',
    ],
    'password' => [
        'letters' => 'La contraseña tiene que incluir al menos una letra.',
        'mixed' => 'La contraseña tiene que incluir mayúsculas y minúsculas.',
        'numbers' => 'La contraseña tiene que incluir al menos un número.',
        'symbols' => 'La contraseña tiene que incluir al menos un símbolo.',
        'uncompromised' => 'Esa contraseña apareció en una filtración de datos. Elegí otra.',
    ],

    'attributes' => [
        'name' => 'el nombre',
        'email' => 'el email',
        'password' => 'la contraseña',
        'title' => 'el título',
        'category' => 'la categoría',
        'excerpt' => 'el resumen',
        'content' => 'el contenido',
        'cover_image' => 'la portada',
        'published_at' => 'la fecha de publicación',
        'quantity' => 'la cantidad',
        'comic_id' => 'el cómic',
    ],
];
