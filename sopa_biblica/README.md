# 📖 Sopa de Letras Bíblica

Minijuego interactivo para la iglesia con temática bíblica.
Desarrollado en PHP puro + CSS + JavaScript vanilla.

---

## 📁 Archivos del proyecto

```
sopa_biblica/
├── index.php     ← Lógica PHP + HTML principal
├── style.css     ← Estilos (tema pergamino medieval)
├── juego.js      ← Interacción del juego (arrastrar, verificar)
└── README.md     ← Este archivo
```

---

## ⚙️ Requisitos

- PHP 7.4 o superior
- Servidor web (Apache, Nginx, XAMPP, Laragon, etc.)
- **No requiere base de datos** (las palabras están en el código)
  → Pero puedes conectar MySQL fácilmente (ver sección más abajo)

---

## 🚀 Instalación rápida

1. Copia la carpeta `sopa_biblica/` dentro de tu servidor:
   - XAMPP → `C:/xampp/htdocs/sopa_biblica/`
   - Laragon → `C:/laragon/www/sopa_biblica/`
   - Linux/Mac → `/var/www/html/sopa_biblica/`

2. Abre en el navegador:
   ```
   http://localhost/sopa_biblica/
   ```

¡Listo! No necesita configuración adicional.

---

## 🎮 Cómo jugar

- Selecciona una categoría: **Personajes**, **Libros** o **Lugares**
- Haz clic y arrastra sobre la grilla para seleccionar una palabra
- Las palabras pueden estar en 8 direcciones (horizontal, vertical, diagonal)
- Al encontrar todas las palabras, aparece la pantalla de victoria
- Pulsa "Nueva partida" para generar una grilla diferente

---

## 🗄️ Conectar con MySQL (opcional)

Para guardar puntajes o tener más palabras, agrega esta conexión en `index.php`:

```php
$pdo = new PDO('mysql:host=localhost;dbname=iglesia_juegos', 'usuario', 'contraseña');
```

### Tabla sugerida para guardar puntajes:
```sql
CREATE DATABASE iglesia_juegos;
USE iglesia_juegos;

CREATE TABLE puntajes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    jugador    VARCHAR(80) NOT NULL,
    categoria  VARCHAR(30) NOT NULL,
    tiempo_seg INT NOT NULL,
    fecha      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🎨 Personalización

### Agregar más palabras
En `index.php`, busca el array `$categorias` y agrega palabras al array correspondiente:

```php
'personajes' => [
    'palabras' => ['MOISES', 'DAVID', 'TU_PALABRA', ...]
```

### Cambiar el tamaño de la grilla
```php
$tamaño = 15;   // Cambia a 12, 18, 20, etc.
```

### Cambiar la cantidad de palabras por partida
```php
$num_palabras = 8;   // Cambia a 6, 10, 12, etc.
```

---

## 🏗️ Posibles mejoras futuras

- [ ] Sistema de login para jugadores
- [ ] Temporizador con puntaje por velocidad
- [ ] Tabla de líderes (leaderboard) con MySQL
- [ ] Modo "versus" entre dos jugadores
- [ ] Versículos como pista al encontrar cada palabra
- [ ] Modo oscuro / claro
