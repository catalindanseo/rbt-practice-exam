<?php

return [
    'description' => 'RBT behavior assessment study guide: preference assessments, skill assessments, ABC data and the RBT role in a functional assessment.',

    'intro' => 'An assessment answers a question before teaching starts: what does this learner like, what can they already do, and why does the behavior happen? RBTs carry out parts of it. The supervisor selects the assessment, interprets it and writes the plan.',

    'tasks' => [
        'B.1' => [
            'name'    => 'Preference assessments',
            'text'    => [
                'A preference assessment finds items and activities that are likely to work as reinforcers. The four common types differ in how many items you show and what you do after a choice.',
                'Preferences change, so repeat the assessment often. And a preferred item is only a good guess: it is a reinforcer when the behavior really increases.',
            ],
            'table'   => [
                ['Type', 'What you do', 'What you learn'],
                [
                    ['Free operant', 'Leave the items out and time how long the learner uses each one', 'Favorites, without taking anything away'],
                    ['Paired stimulus', 'Show two items at a time until every item was shown with every other', 'A clear ranking, but it takes longer'],
                    ['Multiple stimulus without replacement (MSWO)', 'Show all items, remove the chosen one, show the rest again', 'A ranking in less time'],
                    ['Multiple stimulus with replacement (MSW)', 'The chosen item stays, the others are replaced with new ones', 'The top choice among many items'],
                ],
            ],
            'example' => 'You put five toys on the table. Eva takes the car. You put the car away and show the other four again. This is an MSWO.',
        ],
        'B.2' => [
            'name'    => 'Assessments of skills',
            'text'    => [
                'Skill assessments show strengths and gaps in areas such as language, play, self-care and social skills. Curriculum-based assessments follow a teaching program. Developmental assessments compare skills with what is typical at an age. Social skills assessments look at how the learner behaves with others.',
                'Your part is to present the items as you were trained and record what the learner does. Don\'t help, hint or praise correct answers unless the instructions say so.',
            ],
            'example' => 'The item says "Touch your nose". Noah touches his ear. You record an incorrect response and move on. You don\'t teach the answer in the middle of the assessment.',
        ],
        'B.3' => [
            'name'    => 'Functional assessment',
            'text'    => [
                'A functional assessment looks for the reason, or function, of a behavior. It can use interviews, direct observation, and a functional analysis.',
                'In a descriptive assessment you observe and change nothing. ABC data is the common example: the antecedent right before the behavior, the behavior, and the consequence right after it. In a functional analysis conditions are arranged on purpose to test the function. RBTs only help with it under close direction from a qualified supervisor.',
            ],
            'table'   => [
                ['', 'Descriptive assessment', 'Functional analysis'],
                [
                    ['Conditions', 'Natural, nothing is changed', 'Arranged on purpose'],
                    ['Shows', 'What usually happens around the behavior', 'What maintains the behavior'],
                    ['RBT role', 'Observe and record', 'Help only as directed'],
                ],
            ],
            'example' => 'Antecedent: the tablet is taken away. Behavior: Mia screams for 20 seconds. Consequence: she gets the tablet back.',
        ],
    ],

    'mixups' => [
        'Preferred item or reinforcer?'      => 'A learner can pick an item every time and still not work for it. Only an increase in the behavior shows that it is a reinforcer.',
        'MSWO or MSW?'                       => 'The "WO" means without replacement. The chosen item leaves the table, so you get a ranking.',
        'ABC data or a functional analysis?' => 'With ABC data you watch. In a functional analysis conditions are set up on purpose.',
    ],
];
