<?php

namespace App\Services;

use App\ShoppingAisleEnum;
use Illuminate\Support\Str;

/**
 * Finds the shop aisle of an ingredient from keywords in its (French) name.
 *
 * The most specific keyword wins (most words), then the one that comes first in the name:
 * "lait de coco" is a grocery although "lait" is dairy, "farine de maïs" is a flour, not a vegetable.
 */
class ShoppingAisleClassifier
{
    /** Singular, comma separated. Case, accents and plurals are ignored. */
    private const KEYWORDS = [
        'pantry' => 'sel, poivre, eau, sel et poivre, gros sel, fleur de sel, eau tiède, eau chaude, eau froide, glaçon',

        'produce' => 'oignon, ail, citron, tomate, persil, carotte, pomme de terre, pomme, échalote, courgette, basilic, coriandre, ciboulette, orange, poivron, champignon, poireau, banane, aubergine, menthe, poire, fraise, framboise, concombre, céleri, aneth, avocat, salade, endive, ananas, abricot, romarin, navet, potiron, figue, épinard, mangue, chou, chou-fleur, betterave, fenouil, brocoli, kiwi, patate, potimarron, pêche, mandarine, raisin, asperge, roquette, coing, courge, radis, laitue, cerise, pamplemousse, butternut, clémentine, estragon, fruit, légume, haricot vert, petit pois, gingembre, piment frais, petit piment, bouquet garni, melon, pastèque, prune, mirabelle, nectarine, myrtille, mûre, groseille, cassis, rhubarbe, litchi, grenade, châtaigne, marron, artichaut, blette, cresson, mâche, cerfeuil, oseille, panais, topinambour, rutabaga, fève, ciboule, cébette, citronnelle, sauge, plantain, manioc, fruit de la passion, papaye, goyave, cèpe, girolle, morille, pleurote, shiitake, truffe, pousse de soja, germe de soja, pousse, batavia, scarole, mesclun, chicorée, oignon nouveau, jus de citron, jus de citron vert, zeste, noix de coco fraîche, herbe fraîche, gousse d\'ail, cardon, salsifis, pâtisson, christophine, combava, quetsche, airelle, cranberry fraîche, citrouille, canneberge, kaki, ortie, verveine, gombo, aillet, iceberg, griotte, yuzu, pois gourmand, macédoine',

        'meat_and_fish' => 'lardon, jambon, thon frais, saumon, crevette, chorizo, poulet, viande, boeuf, bacon, moule, porc, noix de saint-jacques, saint-jacques, foie gras, foie, calamar, canard, saucisse, lieu, dinde, lard, gambas, poitrine, poitrine fumée, pintade, poisson, veau, agneau, lapin, merguez, chipolata, boudin, andouille, andouillette, cabillaud, colin, merlu, truite, dorade, daurade, bar, sole, lotte, maquereau, sardine fraîche, hareng, rouget, raie, langoustine, homard, crabe, écrevisse, huître, coque, palourde, bulot, poulpe, seiche, encornet, surimi, steak, rosbif, entrecôte, bavette, gigot, côtelette, côte, escalope, filet mignon, rôti, chair à saucisse, saucisson, coppa, pancetta, bresaola, salami, mortadelle, rillettes, pâté de foie, pâté de campagne, pâté en croûte, terrine, magret, gésier, confit de canard, caille, oie, dinde, gibier, chevreuil, sanglier, morue, haddock, espadon, perche, sandre, brochet, limande, carrelet, flétan, anguille, oeuf de lump, oeuf de saumon, tarama, speck, viande des grisons, os à moelle, paleron, gîte, jarret, macreuse, diot, morteau, cervelas, knack, fruit de mer, roussette, aile de raie, volaille, guanciale, prosciutto, tranche fumée, faisan, mouton, chapon, merlan, jambonneau, escargot, poule, poularde, cerf, tripe, abat, scampi, couenne, crépine, ventrèche, saint-pierre, choucroute garnie',

        'fresh' => 'oeuf, beurre, lait, crème, crème fraîche, crème liquide, gruyère, parmesan, mascarpone, fromage, mozzarella, yaourt, feta, emmental, comté, camembert, ricotta, bûche de chèvre, chèvre, roquefort, reblochon, brebis, pâte feuilletée, pâte brisée, pâte sablée, pâte à pizza, pâte à tarte, feuille de brick, brick, tofu, petit suisse, faisselle, margarine, levure fraîche, levure de boulanger fraîche, cheddar, gorgonzola, bleu, cantal, brie, munster, saint-marcellin, boursin, raclette, beaufort, morbier, tomme, mimolette, burrata, halloumi, chantilly, crème chantilly, crème anglaise, lait ribot, lait fermenté, kéfir, saint-nectaire, vacherin, pecorino, grana padano, manchego, gouda, edam, maroilles, st moret, philadelphia, kiri, vache qui rit, cancoillotte, mont d\'or, fourme, saint-môret, pâte à raviole, raviole, gnocchi, pâte fraîche, skyr, seitan, tempeh, cream cheese, cabécou, crottin, babeurre, brousse, brocciu, toastinette, abondance, carré frais, houmous, tzatziki, pâte filo, pâte à ravioli, pâte à pain, levain',

        'bakery' => 'pain, pain de mie, baguette, brioche, pain de campagne, pain burger, pain à burger, pain hamburger, tortilla, wrap, pita, bagel, croûton, croissant, naan, blini, pain pita, muffin anglais, ciabatta, galette de blé',

        'grocery' => 'farine, sucre, levure, levure chimique, maïzena, chocolat, amande, concentré de tomate, gélatine, thon, raisin sec, riz, chapelure, lait de coco, crème de coco, tomate pelée, tomate concassée, coulis, coulis de tomate, sauce tomate, cacao, biscuit, noisette, olive, noix, noix de coco, bicarbonate, pignon, spéculoos, spéculos, pois chiche, semoule, tomate séchée, avoine, flocon, pistache, cerneau, agar-agar, maïs, pruneau, haricot, haricot rouge, haricot blanc, caramel, cornichon, câpre, pâte, boudoir, spaghetti, lasagne, crème de marron, anchois, datte, cassonade, miel, confiture, lentille, fécule, vermicelle, tagliatelle, macaroni, penne, coquillette, boulgour, quinoa, polenta, blé, pois cassé, abricot sec, figue sèche, fruit confit, orange confite, écorce, noix de cajou, cajou, cacahuète, beurre de cacahuète, beurre de cacahouète, pâte à tartiner, nutella, praliné, nougat, nougatine, guimauve, chamallow, bonbon, colorant, vermicelle de riz, nouille, galette de riz, feuille de riz, croustillant, crêpe dentelle, gavotte, petit beurre, petit-beurre, palet breton, sablé, génoise, meringue, corn flakes, céréale, muesli, son d\'avoine, lait concentré, lait concentré sucré, lait en poudre, compote, purée, pain d\'épice, pain azyme, graine, sésame, tournesol, lin, chia, pavot, fruit sec, cranberry, cèpe séché, champignon séché, champignon noir, sardine, coeur de palmier, fond d\'artichaut, crème de cassis en poudre, flan en poudre, sucre vanillé, sirop d\'érable, sirop d\'agave, pâte d\'amande, pâte de pistache, pépite, tapioca, amaretti, oreo, granola, fondant, dragée, crouton, purée de tomate, pulpe de tomate, tomate en boîte, ravioli, cannelloni, risotto, arborio, basmati, macaron, café, thé, thé vert, thé matcha, chicorée soluble, crêpe, fécule de pomme de terre, fraise tagada, farfalle, linguine, canneloni, sarrasin, couscous, flageolet, vergeoise, biscotte, crozet, muscovado, mélasse, orge, millet, chips, nori, arachide, pralin, édulcorant, gelée, panure, poudre à lever, fructose, cookie, galette, feuille de vigne, ramen, smarties, ratatouille, choucroute, pâte à lasagne, papier sulfurisé, nappage, papier toilette, essuie-tout',

        'condiments' => 'huile, vanille, cannelle, muscade, noix de muscade, thym, herbe, herbe de provence, curry, piment, paprika, moutarde, cube de bouillon, bouillon, fond, fond de veau, fond de volaille, fumet, sauce, sauce soja, soja, cumin, vinaigre, clou de girofle, girofle, laurier, safran, origan, mayonnaise, curcuma, quatre-épices, épice, tabasco, fleur d\'oranger, eau de fleur d\'oranger, eau de rose, ketchup, pesto, cardamome, baie, anis, badiane, réglisse, massalé, garam masala, ras el hanout, harissa, wasabi, raifort, tahin, tahini, nuoc-mam, nuoc mam, worcestershire, piment d\'espelette, gingembre en poudre, gingembre moulu, coriandre en poudre, ail semoule, ail en poudre, oignon en poudre, oignon frit, persil séché, arôme, extrait, essence, béchamel, fenugrec, sumac, zaatar, sarriette, marjolaine, genièvre, carvi, colombo, tandoori, cayenne, chili, pâte de curry, cube, viandox, maggi, aïoli, tapenade, chutney, saindoux, graisse, végétaline, mélange, citron confit, amande amère, fève tonka, sel de céleri, vinaigrette, miso, persillade, jus de veau, purée de piment, dashi, aromate, kub or, galanga, dakatine',

        'drinks' => 'vin, rhum, cognac, cidre, liqueur, alcool, calvados, kirsch, vodka, bière, champagne, porto, whisky, marsala, madère, armagnac, grand marnier, cointreau, amaretto, gin, tequila, martini, pastis, ricard, limoncello, triple sec, curaçao, crème de cassis, get 27, baileys, malibu, sirop, jus, jus d\'orange, jus de pomme, jus d\'ananas, jus de raisin, jus de cranberry, jus de fruit, jus de tomate, limonade, coca, coca-cola, soda, tonic, schweppes, eau gazeuse, eau pétillante, perrier, sprite, saké, mirin, vermouth, campari, aperol, prosecco, crémant, muscat, sangria, eau de vie, lait d\'amande, lait de soja, boisson, eau de coco, riesling, grenadine, cola, muscadet, xérès, sauternes, monbazillac, banyuls, cachaça, noilly prat, génépi, expresso, angostura, marc',
    ];

    /** @var array<int, array{words: array<int, string>, aisle: ShoppingAisleEnum}>|null */
    private ?array $index = null;

    public function classify(string $label): ShoppingAisleEnum
    {
        $words = $this->words($label);
        $best = null;

        foreach ($this->index() as $keyword) {
            $position = $this->position($keyword['words'], $words);

            if ($position === null) {
                continue;
            }

            // "sel" or "eau" alone are at home, "beurre demi-sel" or "lait et eau de coco" are not
            if ($keyword['aisle'] === ShoppingAisleEnum::PANTRY && count($keyword['words']) < count($words) && $position > 0) {
                continue;
            }

            $score = [count($keyword['words']), -$position];

            if ($best === null || $score > $best['score']) {
                $best = ['score' => $score, 'aisle' => $keyword['aisle']];
            }
        }

        return $best['aisle'] ?? ShoppingAisleEnum::OTHER;
    }

    private function index(): array
    {
        return $this->index ??= collect(self::KEYWORDS)
            ->flatMap(fn (string $keywords, string $aisle) => collect(explode(',', $keywords))
                ->map(fn (string $keyword) => [
                    'words' => $this->words($keyword),
                    'aisle' => ShoppingAisleEnum::from($aisle),
                ]))
            ->all();
    }

    /** @return array<int, string> */
    private function words(string $text): array
    {
        $text = Str::lower(Str::ascii($text));
        $words = preg_split('/[^a-z0-9]+/', $text, flags: PREG_SPLIT_NO_EMPTY);

        return array_map(fn (string $word) => strlen($word) > 3 ? rtrim($word, 'sx') : $word, $words);
    }

    private function position(array $needle, array $haystack): ?int
    {
        for ($i = 0; $i <= count($haystack) - count($needle); $i++) {
            if (array_slice($haystack, $i, count($needle)) === $needle) {
                return $i;
            }
        }

        return null;
    }
}
