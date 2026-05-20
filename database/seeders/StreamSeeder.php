<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stream;
use App\Models\Category;
use App\Models\Episode;

class StreamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Set this to true to use local files (e.g. 'storage/streams/video.mp4')
        // Set to false to use external dummy URLs
        $useLocalFiles = false;

        $categories = Category::all();
        $getCatId = function () use ($categories) {
            return $categories->random()->id;
        };

        // ----------------------
        // 20 PELÍCULAS
        // Array format: [Title, Description, Video URL, Cover URL]
        // ----------------------
        $movies = [
            [
                'Origen',
                'Un ladrón que roba secretos corporativos a través del uso de la tecnología de compartir sueños.',
                $useLocalFiles ? 'streams/inception.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/inception.jpg' : 'https://placehold.co/200x300/222/fff?text=Origen'
            ],
            [
                'El Caballero Oscuro',
                'Cuando la amenaza conocida como el Joker causa estragos y caos en la gente de Gotham.',
                $useLocalFiles ? 'streams/dark_knight.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/dark_knight.jpg' : 'https://placehold.co/200x300/222/fff?text=El+Caballero+Oscuro'
            ],
            [
                'Interstellar',
                'Un equipo de exploradores viaja a través de un agujero de gusano en el espacio.',
                $useLocalFiles ? 'streams/interstellar.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/interstellar.jpg' : 'https://placehold.co/200x300/222/fff?text=Interstellar'
            ],
            [
                'Pulp Fiction',
                'Las vidas de dos sicarios de la mafia, un boxeador, un gánster y su esposa se entrelazan.',
                $useLocalFiles ? 'streams/pulp_fiction.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/pulp_fiction.jpg' : 'https://placehold.co/200x300/222/fff?text=Pulp+Fiction'
            ],
            [
                'Matrix',
                'Un hacker informático aprende de rebeldes misteriosos sobre la verdadera naturaleza de su realidad.',
                $useLocalFiles ? 'streams/matrix.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/matrix.jpg' : 'https://placehold.co/200x300/222/fff?text=Matrix'
            ],
            [
                'El Club de la Lucha',
                'Un oficinista insomne y un fabricante de jabón despreocupado forman un club de lucha subterráneo.',
                $useLocalFiles ? 'streams/fight_club.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/fight_club.jpg' : 'https://placehold.co/200x300/222/fff?text=El+Club+de+la+Lucha'
            ],
            [
                'Forrest Gump',
                'Eventos históricos se desarrollan desde la perspectiva de un hombre de Alabama.',
                $useLocalFiles ? 'streams/forrest_gump.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/forrest_gump.jpg' : 'https://placehold.co/200x300/222/fff?text=Forrest+Gump'
            ],
            [
                'El Padrino',
                'El patriarca envejecido de una dinastía del crimen organizado transfiere el control a su hijo.',
                $useLocalFiles ? 'streams/godfather.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/godfather.jpg' : 'https://placehold.co/200x300/222/fff?text=El+Padrino'
            ],
            [
                'Dune',
                'El hijo de una familia noble se le confía la protección del activo más valioso de la galaxia.',
                $useLocalFiles ? 'streams/dune.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/dune.jpg' : 'https://placehold.co/200x300/222/fff?text=Dune'
            ],
            [
                'Blade Runner 2049',
                'El descubrimiento de un secreto largamente enterrado lleva a K a rastrear a Rick Deckard.',
                $useLocalFiles ? 'streams/blade_runner.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/blade_runner.jpg' : 'https://placehold.co/200x300/222/fff?text=Blade+Runner+2049'
            ],
            [
                'Vengadores: Endgame',
                'Los Vengadores se reúnen una vez más para deshacer las acciones de Thanos.',
                $useLocalFiles ? 'streams/endgame.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/endgame.jpg' : 'https://placehold.co/200x300/222/fff?text=Endgame'
            ],
            [
                'Spider-Man: No Way Home',
                'Peter pide ayuda al Doctor Strange y enemigos de otros mundos comienzan a aparecer.',
                $useLocalFiles ? 'streams/spiderman.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/spiderman.jpg' : 'https://placehold.co/200x300/222/fff?text=Spider-Man'
            ],
            [
                'El Rey León',
                'Simba y su padre son el objetivo de su tío amargado, que quiere ascender al trono.',
                $useLocalFiles ? 'streams/lion_king.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/lion_king.jpg' : 'https://placehold.co/200x300/222/fff?text=El+Rey+Le%C3%B3n'
            ],
            [
                'Toy Story',
                'Un muñeco vaquero se siente amenazado cuando una nueva figura de acción lo suplanta.',
                $useLocalFiles ? 'streams/toy_story.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/toy_story.jpg' : 'https://placehold.co/200x300/222/fff?text=Toy+Story'
            ],
            [
                'Frozen',
                'La Reina Elsa usa accidentalmente su poder para convertir cosas en hielo.',
                $useLocalFiles ? 'streams/frozen.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/frozen.jpg' : 'https://placehold.co/200x300/222/fff?text=Frozen'
            ],
            [
                'Coco',
                'Miguel entra en la Tierra de los Muertos para encontrar a su tatarabuelo.',
                $useLocalFiles ? 'streams/coco.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/coco.jpg' : 'https://placehold.co/200x300/222/fff?text=Coco'
            ],
            [
                'Cadena Perpetua',
                'Dos hombres encarcelados se unen a lo largo de varios años encontrando redención.',
                $useLocalFiles ? 'streams/shawshank.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/shawshank.jpg' : 'https://placehold.co/200x300/222/fff?text=Cadena+Perpetua'
            ],
            [
                'Gladiator',
                'Un ex general romano se dispone a vengarse del emperador corrupto.',
                $useLocalFiles ? 'streams/gladiator.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/gladiator.jpg' : 'https://placehold.co/200x300/222/fff?text=Gladiator'
            ],
            [
                'Titanic',
                'Un aristócrata se enamora de un artista pobre a bordo del Titanic.',
                $useLocalFiles ? 'streams/titanic.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/titanic.jpg' : 'https://placehold.co/200x300/222/fff?text=Titanic'
            ],
            [
                'Avatar',
                'Un infante de marina en Pandora se debate entre seguir órdenes y proteger el mundo.',
                $useLocalFiles ? 'streams/avatar.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/avatar.jpg' : 'https://placehold.co/200x300/222/fff?text=Avatar'
            ],
        ];

        foreach ($movies as $movie) {
            Stream::create([
                'title' => $movie[0],
                'description' => $movie[1],
                'category_id' => $getCatId(),
                'video_url' => $movie[2],
                'cover_img' => $movie[3],
                'isMovie' => true,
            ]);
        }

        // ----------------------
        // 10 SERIES
        // Array format: [Title, Description, Video URL, Cover URL]
        // ----------------------
        $seriesData = [
            [
                'Breaking Bad',
                'Un profesor de química recurre a la venta de metanfetamina.',
                $useLocalFiles ? 'streams/breaking_bad.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/breaking_bad.jpg' : 'https://placehold.co/200x300/222/fff?text=Breaking+Bad'
            ],
            [
                'Stranger Things',
                'Amigos deben enfrentarse a fuerzas sobrenaturales aterradoras.',
                $useLocalFiles ? 'streams/stranger_things.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/stranger_things.jpg' : 'https://placehold.co/200x300/222/fff?text=Stranger+Things'
            ],
            [
                'Juego de Tronos',
                'Familias nobles luchan por el control de las tierras de Poniente.',
                $useLocalFiles ? 'streams/got.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/got.jpg' : 'https://placehold.co/200x300/222/fff?text=Juego+de+Tronos'
            ],
            [
                'The Mandalorian',
                'Los viajes de un cazarecompensas solitario en los confines de la galaxia.',
                $useLocalFiles ? 'streams/mandalorian.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/mandalorian.jpg' : 'https://placehold.co/200x300/222/fff?text=The+Mandalorian'
            ],
            [
                'The Witcher',
                'Geralt de Rivia lucha por encontrar su lugar en un mundo malvado.',
                $useLocalFiles ? 'streams/witcher.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/witcher.jpg' : 'https://placehold.co/200x300/222/fff?text=The+Witcher'
            ],
            [
                'Friends',
                'Vidas personales y profesionales de seis amigos en Manhattan.',
                $useLocalFiles ? 'streams/friends.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/friends.jpg' : 'https://placehold.co/200x300/222/fff?text=Friends'
            ],
            [
                'The Office',
                'Un falso documental sobre un grupo de trabajadores de oficina típicos.',
                $useLocalFiles ? 'streams/office.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/office.jpg' : 'https://placehold.co/200x300/222/fff?text=The+Office'
            ],
            [
                'Black Mirror',
                'Serie de antología que explora un multiverso retorcido y de alta tecnología.',
                $useLocalFiles ? 'streams/black_mirror.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/black_mirror.jpg' : 'https://placehold.co/200x300/222/fff?text=Black+Mirror'
            ],
            [
                'Chernobyl',
                'La explosión en la planta de energía nuclear de Chernobyl.',
                $useLocalFiles ? 'streams/chernobyl.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/chernobyl.jpg' : 'https://placehold.co/200x300/222/fff?text=Chernobyl'
            ],
            [
                'Arcane',
                'La historia sigue los orígenes de dos campeones icónicos de la Liga.',
                $useLocalFiles ? 'streams/arcane.mp4' : 'https://www.w3schools.com/html/mov_bbb.mp4',
                $useLocalFiles ? 'cover/arcane.jpg' : 'https://placehold.co/200x300/222/fff?text=Arcane'
            ],
        ];

        foreach ($seriesData as $serieInfo) {
            $serie = Stream::create([
                'title' => $serieInfo[0],
                'description' => $serieInfo[1],
                'category_id' => $getCatId(),
                'video_url' => $serieInfo[2],
                'cover_img' => $serieInfo[3],
                'isMovie' => false,
            ]);

            // Añadir Episodios
            for ($s = 1; $s <= 2; $s++) {
                for ($e = 1; $e <= 5; $e++) {
                    Episode::create([
                        'stream_id' => $serie->id,
                        'title' => "Capítulo $e: " . $serieInfo[0],
                        'description' => "Esta es la descripción para la temporada $s episodio $e de la serie " . $serieInfo[0] . ".",
                        'season_number' => $s,
                        'episode_number' => $e,
                    ]);
                }
            }
        }
    }
}
