<?php
// 1. ARREGLO (Array) - Almacenamos canciones en un arreglo (lista)
echo "-------- ARREGLO (Array) --------\n";
$canciones = array("Bohemian Rhapsody", "Shape of You", "Lose Yourself");
echo "Canciones en el arreglo: \n";
foreach ($canciones as $cancion) {
    echo $cancion . "\n"; // Muestra cada canción del arreglo
}
echo "\n";

// 2. PILA (Stack) - Último en entrar, primero en salir (LIFO)
echo "-------- PILA (Stack) --------\n";
$pila = array(); // Creamos una pila vacía
// Agregamos canciones a la pila
array_push($pila, "Bohemian Rhapsody");
array_push($pila, "Shape of You");
array_push($pila, "Lose Yourself");

// Mostramos las canciones en la pila (última canción agregada es la primera en salir)
echo "Historial de reproducción (Pila): \n";
while (count($pila) > 0) {
    echo array_pop($pila) . "\n"; // Elimina y muestra la última canción agregada
}
echo "\n";

// 3. COLA (Queue) - Primero en entrar, primero en salir (FIFO)
echo "-------- COLA (Queue) --------\n";
$cola = array(); // Creamos una cola vacía
// Agregamos canciones a la cola
array_push($cola, "Bohemian Rhapsody");
array_push($cola, "Shape of You");
array_push($cola, "Lose Yourself");

// Mostramos las canciones en la cola (primera canción agregada es la primera en salir)
echo "Canciones siguientes (Cola): \n";
while (count($cola) > 0) {
    echo array_shift($cola) . "\n"; // Elimina y muestra la primera canción agregada
}
echo "\n";

// 4. LISTA ENLAZADA (Linked List) - Cada canción apunta a la siguiente
echo "-------- LISTA ENLAZADA (Linked List) --------\n";
// Definimos la clase Nodo para la lista enlazada
class Nodo {
    public $cancion;
    public $siguiente;

    public function __construct($cancion) {
        $this->cancion = $cancion;
        $this->siguiente = null;
    }
}

// Creamos los nodos para las canciones
$primeraCancion = new Nodo("Bohemian Rhapsody");
$segundaCancion = new Nodo("Shape of You");
$terceraCancion = new Nodo("Lose Yourself");

// Enlazamos los nodos
$primeraCancion->siguiente = $segundaCancion;
$segundaCancion->siguiente = $terceraCancion;

// Mostramos las canciones en la lista enlazada
echo "Playlist de canciones (Lista Enlazada): \n";
$actual = $primeraCancion;
while ($actual !== null) {
    echo $actual->cancion . "\n"; // Muestra la canción y va al siguiente nodo
    $actual = $actual->siguiente; // Va al siguiente nodo
}
echo "\n";

// 5. ÁRBOL (Tree) - Representamos jerarquía de géneros musicales
echo "-------- ÁRBOL (Tree) --------\n";
// Creamos la clase Nodo del árbol
class NodoArbol {
    public $genero;
    public $subGeneros = array(); // Subgéneros como hijos

    public function __construct($genero) {
        $this->genero = $genero;
    }

    public function agregarSubgenero($subGenero) {
        $this->subGeneros[] = $subGenero;
    }

    public function mostrarArbol($nivel = 0) {
        // Mostrar el género y sus subgéneros (si los tiene)
        echo str_repeat("-", $nivel) . $this->genero . "\n"; // Muestra el género
        foreach ($this->subGeneros as $subGenero) {
            $subGenero->mostrarArbol($nivel + 1); // Llama recursivamente a los subgéneros
        }
    }
}

// Creamos los géneros y subgéneros
$musica = new NodoArbol("Música");
$rock = new NodoArbol("Rock");
$rockClasico = new NodoArbol("Rock Clásico");
$rock->agregarSubgenero($rockClasico);
$electronica = new NodoArbol("Electrónica");
$house = new NodoArbol("House");
$electronica->agregarSubgenero($house);

// Agregamos los géneros al árbol principal
$musica->agregarSubgenero($rock);
$musica->agregarSubgenero($electronica);

// Mostramos el árbol
echo "Jerarquía de géneros musicales (Árbol): \n";
$musica->mostrarArbol();
echo "\n";

// 6. GRAFO (Graph) - Recomendaciones basadas en preferencias (usuarios que vieron X también vieron Y)
echo "-------- GRAFO (Graph) --------\n";
// Creamos la clase Nodo para el grafo
class NodoGrafo {
    public $cancion;
    public $recomendaciones = array();

    public function __construct($cancion) {
        $this->cancion = $cancion;
    }

    public function agregarRecomendacion($cancionRecomendada) {
        $this->recomendaciones[] = $cancionRecomendada;
    }

    public function mostrarRecomendaciones() {
        echo "Recomendaciones para: " . $this->cancion . "\n";
        foreach ($this->recomendaciones as $recomendacion) {
            echo "- " . $recomendacion . "\n"; // Muestra las canciones recomendadas
        }
    }
}

// Creamos algunas canciones con recomendaciones
$cancion1 = new NodoGrafo("Bohemian Rhapsody");
$cancion2 = new NodoGrafo("Shape of You");
$cancion3 = new NodoGrafo("Lose Yourself");

$cancion1->agregarRecomendacion("Shape of You");
$cancion1->agregarRecomendacion("Lose Yourself");

$cancion2->agregarRecomendacion("Bohemian Rhapsody");

$cancion3->agregarRecomendacion("Shape of You");

// Mostramos las recomendaciones
echo "Recomendaciones de canciones: \n";
$cancion1->mostrarRecomendaciones();
$cancion2->mostrarRecomendaciones();
$cancion3->mostrarRecomendaciones();
?>
