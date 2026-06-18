# 📖 Sopa de Letras Bíblica

Un mini-juego web de **sopa de letras** con temática bíblica: encuentra palabras escondidas en una grilla de 15×15, organizadas en distintas categorías relacionadas con la Biblia.

## 📖 ¿De qué trata?

El juego genera una grilla con palabras ocultas en las 8 direcciones posibles (horizontal, vertical y diagonal, en ambos sentidos). El jugador debe hacer clic y arrastrar sobre la grilla para seleccionar las palabras de una lista visible en el panel lateral. Al encontrarlas todas, se muestra una pantalla de victoria.

**Características principales:**
- 🗂️ **3 categorías** para elegir: **Personajes** (Moisés, David, Jesús, Pablo...), **Libros** (Génesis, Salmos, Romanos...) y **Lugares** (Belén, Jerusalén, Egipto...).
- 🎲 Cada partida genera una **grilla aleatoria distinta**, con 8 palabras elegidas al azar de la categoría seleccionada.
- 🖱️ Selección de palabras por **clic y arrastre**, con validación automática (reconoce la palabra escrita de derecha a izquierda o de izquierda a derecha).
- ✅ Marcador en vivo de palabras encontradas y pantalla de victoria al completar la sopa.
- 🔄 Botón de **"Nueva partida"** para jugar otra ronda sin recargar manualmente.
- 📜 Diseño visual con temática de **pergamino antiguo** (tipografías Cinzel y Crimson Pro).

## 🎯 ¿A quién está dirigido?

Este proyecto está pensado para:

- **Iglesias, grupos de jóvenes o escuelas dominicales** que buscan una actividad ligera y didáctica para repasar nombres de personajes, libros y lugares bíblicos.
- **Familias o personas que juegan solas**, ya que a diferencia de mis otros minijuegos bíblicos (Pasapalabra y ¿Quién Soy?), este no requiere varios jugadores ni registrar nombres: se puede jugar individualmente en cualquier momento.
- **Desarrolladores en formación** interesados en un ejemplo simple de juego basado en sesión de PHP (`$_SESSION`) combinado con interacción de arrastre en JavaScript vanilla.

## 🛠️ Tecnologías usadas

- **PHP** — generación del tablero (algoritmo de colocación de palabras en 8 direcciones), manejo de sesión y verificación de respuestas vía AJAX.
- **JavaScript** — interacción de clic-y-arrastre sobre la grilla y comunicación con el backend.
- **HTML5 + CSS3** — estructura y diseño visual con temática de pergamino (tipografías Cinzel y Crimson Pro vía Google Fonts).
- **No requiere base de datos**: las palabras de cada categoría están definidas directamente en el código PHP.

## 🚀 Cómo ejecutarlo localmente

1. Necesitas **PHP 7.4+** y un servidor web (recomendado: [Laragon](https://laragon.org/) o XAMPP).
2. Clona este repositorio:
   ```bash
   git clone https://github.com/MenachoJamir/Minijuego_SopaBiblica.git
   ```
3. Coloca la carpeta `sopa_biblica/` dentro de tu servidor (por ejemplo `C:/laragon/www/sopa_biblica/`), o ejecuta el servidor embebido de PHP desde esa carpeta:
   ```bash
   php -S localhost:8000
   ```
4. Abre tu navegador en `http://localhost:8000`. No necesita configuración adicional.

## 🎮 Cómo se juega

1. Elige una categoría: **Personajes**, **Libros** o **Lugares**.
2. Busca en la grilla las palabras que aparecen en la lista del panel lateral.
3. Haz clic y arrastra sobre las letras para seleccionar una palabra (en cualquier dirección, incluso diagonal o al revés).
4. Cada palabra encontrada se marca automáticamente en la lista y suma al marcador.
5. Al encontrar las 8 palabras aparece la pantalla de victoria; presiona **"Jugar de nuevo"** o **"Nueva partida"** para generar otra grilla.

## 🏗️ Posibles mejoras futuras

- Temporizador con puntaje por velocidad de resolución.
- Tabla de líderes (leaderboard) conectada a MySQL.
- Modo "versus" entre dos jugadores.
- Mostrar un versículo relacionado como dato curioso al encontrar cada palabra.

## ✍️ Autor

Proyecto desarrollado por **Jamir Menacho** como parte de su portafolio de proyectos en desarrollo de software (PHP, JavaScript).
