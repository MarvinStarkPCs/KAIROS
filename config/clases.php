<?php

/*
 * Texto propio de cada página /clases/{slug}, escrito para ese instrumento (no es una plantilla
 * con el nombre cambiado). Se suma a la descripción del programa que se edita en el panel.
 * La clave es el slug que arma App\Support\PublicPrograms. Un programa sin entrada aquí
 * muestra solo su descripción.
 *
 * - lead: párrafo de entrada. También se usa como descripción del Course en el JSON-LD.
 * - audience: a quién va dirigida.
 * - learn: qué se aprende (lista).
 * - levels: niveles y cómo se ubica al estudiante.
 * - modality: cómo es la clase.
 */

return [

    'piano' => [
        'lead' => 'El piano es el instrumento más completo para entender la música: en un mismo teclado tocas la melodía con una mano y la armonía con la otra, y ves con claridad cómo se forman las escalas y los acordes. Por eso muchos músicos empiezan por aquí, aunque después se dediquen a otro instrumento.',
        'audience' => 'Las clases de piano son para niños desde los 4 años, jóvenes y adultos que quieren aprender desde cero o retomar lo que dejaron. No necesitas tener piano en casa para empezar: con un teclado sencillo puedes practicar lo que trabajas en clase.',
        'learn' => [
            'Postura, posición de las manos y digitación correcta para no cansarte ni lesionarte.',
            'Lectura de partituras en clave de sol y clave de fa.',
            'Escalas, acordes e independencia entre la mano derecha y la izquierda.',
            'Acompañamiento de canciones con acordes y ritmos de distintos estilos.',
            'Repertorio a tu medida, de piezas clásicas a canciones populares y de alabanza.',
        ],
        'levels' => 'Si nunca has tocado, empiezas por el reconocimiento del teclado y las primeras piezas a dos manos. Si ya tocas, en la clase gratis el profesor escucha lo que sabes y te propone por dónde seguir, para que no repitas lo que ya dominas.',
        'modality' => 'Las clases son presenciales en la sede de la academia, en el barrio Las Llanadas de Ocaña, con un profesor que corrige la técnica en el momento. Cada semana sales con ejercicios concretos para practicar en casa.',
    ],

    'violin' => [
        'lead' => 'El violín no tiene trastes ni teclas que marquen dónde va cada nota: la afinación la construyen tu oído y tus dedos. Eso lo hace exigente al principio, pero también es lo que hace tan expresivo su sonido. Con buena guía desde el primer día, los avances se escuchan muy rápido.',
        'audience' => 'Es una clase para niños, jóvenes y adultos con paciencia y ganas de entrenar el oído. Los niños pequeños suelen empezar con violines de tamaño reducido (1/4 o 1/2); el profesor te orienta sobre la medida adecuada antes de que compres o alquiles uno.',
        'learn' => [
            'Cómo sostener el violín y el arco sin tensión en hombros, cuello y muñeca.',
            'Producción de un sonido limpio: peso, velocidad y punto de contacto del arco.',
            'Afinación con la mano izquierda y entrenamiento auditivo.',
            'Lectura musical aplicada al violín, golpes de arco y primeras posiciones.',
            'Obras y canciones para tocar solo o acompañado por otros instrumentos.',
        ],
        'levels' => 'Al comenzar se trabaja con cuerdas al aire y escalas sencillas hasta que el sonido es estable. Quien ya tiene bases avanza hacia cambios de posición, vibrato y repertorio más exigente, según lo que el profesor observe en la primera clase.',
        'modality' => 'Las clases son presenciales en Ocaña. En el violín la corrección directa es clave, porque los vicios de postura del arco cuestan mucho de quitar después. El profesor revisa cada clase cómo estás tocando y ajusta los ejercicios.',
    ],

    'guitarra-electrica' => [
        'lead' => 'La guitarra eléctrica es el sonido del rock, el blues, el pop y de buena parte de la música que se toca hoy en las bandas, incluidas las de las iglesias. Aprender a tocarla no es solo saber acordes: también es dominar el ritmo, los riffs, los solos y el manejo del amplificador y los efectos.',
        'audience' => 'Es para jóvenes y adultos que sueñan con tocar en una banda, y también para quien ya toca guitarra acústica y quiere pasar al sonido eléctrico. Si vienes de la acústica, ya tienes medio camino recorrido; si empiezas de cero, también puedes.',
        'learn' => [
            'Acordes de quinta (power chords), riffs y patrones de rasgueo con púa.',
            'Escala pentatónica, bends, ligados y vibrato para tus primeros solos.',
            'Técnica de púa alternada y control del ruido de las cuerdas que no suenan.',
            'Uso del amplificador, la distorsión y los efectos básicos.',
            'Tocar con pista y con otros músicos, cuidando el tiempo y la dinámica.',
        ],
        'levels' => 'Para empezar, la primera clase es una clase de prueba gratuita: el profesor conoce tu nivel y tus gustos musicales y te cuenta cómo seguir. Con eso decides con calma si continúas.',
        'modality' => 'La clase es presencial en la sede del barrio Las Llanadas, en Ocaña. Reserva el horario que te sirva y llega unos minutos antes. Si tienes guitarra, tráela para que el profesor la revise; si no, avísanos al reservar.',
    ],

    'canto' => [
        'lead' => 'Tu voz es un instrumento que llevas contigo siempre, pero como cualquier instrumento necesita técnica. Cantar bien no depende solo del talento: respiración, apoyo y colocación se aprenden, y con ellas tu voz gana potencia, afinación y resistencia sin lastimarse.',
        'audience' => 'Las clases de canto son para niños, jóvenes y adultos que quieren cantar con más seguridad: en la iglesia, en un grupo, en eventos o simplemente por gusto. No necesitas "tener buena voz" para empezar; la mayoría de las personas que dicen desafinar mejoran mucho con entrenamiento auditivo.',
        'learn' => [
            'Respiración diafragmática y apoyo para sostener las frases sin quedarte sin aire.',
            'Afinación y entrenamiento del oído para cantar con otros y con acompañamiento.',
            'Vocalización, dicción y proyección de la voz.',
            'Cuidado vocal: calentamiento, hidratación y cómo evitar la ronquera.',
            'Interpretación y presencia escénica para cantar en público con confianza.',
        ],
        'levels' => 'Cada voz es distinta, así que el primer paso es conocer la tuya: tu registro, tu tesitura y qué te cuesta más. A partir de ahí, el profesor elige ejercicios y canciones que te retan sin forzar la voz, tanto si empiezas como si ya cantas.',
        'modality' => 'Las clases son presenciales en Ocaña. En canto es especialmente útil que el profesor te escuche en persona, porque muchos detalles de postura y tensión se notan mejor de cerca que en una grabación.',
    ],

    'bateria' => [
        'lead' => 'La batería es el corazón de cualquier banda: marca el tiempo, sostiene el ritmo y le da energía a cada canción. Tocarla bien exige coordinar manos y pies a la vez, una habilidad que se entrena paso a paso y que también ayuda a la concentración y a canalizar la energía.',
        'audience' => 'Es una clase para niños, jóvenes y adultos que disfrutan del ritmo. Para practicar en casa no hace falta una batería completa al principio: un pad de práctica y unas baquetas bastan para avanzar en la técnica de manos.',
        'learn' => [
            'Agarre de las baquetas, postura en el banco y ajuste de la batería a tu cuerpo.',
            'Rudimentos: golpes simples, dobles, paradiddles y redobles.',
            'Coordinación e independencia entre manos y pies.',
            'Ritmos de rock, pop, baladas y ritmos latinos, con sus variaciones y rellenos.',
            'Tocar con metrónomo y sobre canciones para ganar precisión en el tiempo.',
        ],
        'levels' => 'Al comenzar se trabaja con ritmos básicos y la lectura rítmica más simple. Con el avance llegan los rellenos, los cambios de compás y estilos más complejos. Si ya tocas, la clase gratis sirve para que el profesor te ubique en el punto justo.',
        'modality' => 'Las clases son presenciales en la sede de la academia en el barrio Las Llanadas, con batería para tocar durante la clase. El profesor te deja rutinas cortas de práctica para la semana.',
    ],

];
