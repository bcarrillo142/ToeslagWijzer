<?php

return [
    'allowances' => [
        'zorgtoeslag' => [
            'name' => 'Zorgtoeslag',
            'category' => 'Zorg',
            'icon' => '+',
            'intro' => 'Een bijdrage in de kosten van uw Nederlandse zorgverzekering.',
            'sections' => [
                'Waarvoor is deze toeslag?' => ['Zorgtoeslag helpt mensen met een lager inkomen om hun zorgverzekering te betalen.'],
                'Waar hangt het van af?' => ['Uw inkomen, uw vermogen en of u een toeslagpartner hebt spelen een rol.'],
            ],
            'sources' => ['Dienst Toeslagen' => 'https://www.belastingdienst.nl/wps/wcm/connect/nl/zorgtoeslag/'],
        ],
        'huurtoeslag' => [
            'name' => 'Huurtoeslag',
            'category' => 'Wonen',
            'icon' => '⌂',
            'intro' => 'Een bijdrage in de huur voor uw zelfstandige woning.',
            'sections' => [
                'Waarvoor is deze toeslag?' => ['Huurtoeslag is een bijdrage in de huurkosten van een zelfstandige woning.'],
                'Waar hangt het van af?' => ['Onder andere de rekenhuur, uw inkomen, uw vermogen en uw huishouden tellen mee.'],
            ],
            'sources' => ['Dienst Toeslagen' => 'https://www.belastingdienst.nl/wps/wcm/connect/nl/huurtoeslag/'],
        ],
        'kinderopvangtoeslag' => [
            'name' => 'Kinderopvangtoeslag',
            'category' => 'Kinderen',
            'icon' => '♡',
            'intro' => 'Een bijdrage in de kosten van geregistreerde kinderopvang.',
            'sections' => [
                'Waarvoor is deze toeslag?' => ['Kinderopvangtoeslag helpt ouders bij de kosten van opvang bij een geregistreerde opvangorganisatie.'],
                'Waar hangt het van af?' => ['Het aantal opvanguren, het uurtarief, uw inkomen en uw opvangsituatie zijn belangrijk.'],
            ],
            'sources' => ['Dienst Toeslagen' => 'https://www.belastingdienst.nl/wps/wcm/connect/nl/kinderopvangtoeslag/'],
        ],
        'kindgebonden-budget' => [
            'name' => 'Kindgebonden budget',
            'category' => 'Kinderen',
            'icon' => '★',
            'intro' => 'Een bijdrage voor gezinnen met kinderen jonger dan 18 jaar.',
            'sections' => [
                'Waarvoor is deze toeslag?' => ['Kindgebonden budget is een bijdrage in de kosten voor kinderen.'],
                'Waar hangt het van af?' => ['Uw inkomen, vermogen, gezinssituatie en het aantal kinderen bepalen mede het bedrag.'],
            ],
            'sources' => ['Dienst Toeslagen' => 'https://www.belastingdienst.nl/wps/wcm/connect/nl/kindgebonden-budget/'],
        ],
    ],

    'faqs' => [
        'Heb ik DigiD nodig voor ToeslagWijzer?' => 'Nee. ToeslagWijzer geeft algemene informatie en vraagt in deze versie geen DigiD of BSN.',
        'Berekent ToeslagWijzer mijn echte toeslagbedrag?' => 'Nee. U krijgt uitleg en links naar de officiële proefberekening van Dienst Toeslagen.',
        'Wordt mijn aanvraag naar de overheid gestuurd?' => 'Nee. Deze website is een zelfstandig schoolproject en verstuurt geen aanvragen.',
        'Welke gegevens zijn belangrijk?' => 'Dat verschilt per toeslag. Denk bijvoorbeeld aan inkomen, huishouden, huur en opvanguren.',
    ],
];
