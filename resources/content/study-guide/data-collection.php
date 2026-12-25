<?php

return [
    'description' => 'RBT data collection study guide: frequency, duration, latency, IRT, interval recording, graphs and procedural fidelity, with worked examples.',

    'intro' => 'Supervisors decide what to keep, change or stop from the numbers you write down. This area asks you to pick the right way to measure a behavior, do the simple math and read a graph.',

    'tasks' => [
        'A.1' => [
            'name'    => 'Continuous measurement',
            'text'    => [
                'Continuous measurement records every occurrence of the behavior during the observation. Nothing is missed, but it needs your full attention.',
                'Choose the measure from the question that the supervisor wants to answer: how many, how long, how soon, or how far apart.',
            ],
            'table'   => [
                ['Measure', 'What you record', 'Fits when'],
                [
                    ['Frequency', 'How many times the behavior happens', 'It has a clear start and end, such as hand raising'],
                    ['Duration', 'How long it lasts, from start to end', 'The length matters, such as a tantrum'],
                    ['Latency', 'The time from the instruction to the start of the response', 'The learner is slow to begin'],
                    ['Inter-response time (IRT)', 'The time from the end of one response to the start of the next', 'Responses come too fast, such as bites of food'],
                ],
            ],
            'example' => 'You say "Sit down". Leo starts to sit after 12 seconds and stays seated for 4 minutes. The latency is 12 seconds. The duration of sitting is 4 minutes.',
        ],
        'A.2' => [
            'name'    => 'Discontinuous measurement',
            'text'    => [
                'Discontinuous measurement splits the observation into intervals and records only a sample. It is easier when you also have to teach, but the result is an estimate.',
                'The exam often asks about the direction of the error, so learn which method counts too much and which counts too little.',
            ],
            'table'   => [
                ['Method', 'Score the interval when', 'Error'],
                [
                    ['Partial interval', 'The behavior happens at any point in it', 'Overestimates how long the behavior lasts'],
                    ['Whole interval', 'The behavior lasts for the entire interval', 'Underestimates it'],
                    ['Momentary time sampling', 'The behavior is happening at the moment the interval ends', 'Can miss short behaviors between the checks'],
                ],
            ],
            'example' => 'In a 10-second interval Ana hums for 2 seconds and stops. Partial interval: scored. Whole interval: not scored. Momentary time sampling: not scored, unless she hums exactly at second 10.',
        ],
        'A.3' => [
            'name'    => 'Permanent product recording',
            'text'    => [
                'Some behaviors leave something behind that you can count later: finished worksheets, made beds, broken pencils. You measure the result, so you don\'t have to watch the behavior.',
                'The weak point is that you don\'t know who did it or how. A completed worksheet does not show how much help the learner got.',
            ],
            'example' => 'After the session you count 14 correct answers on the worksheet. That is a permanent product.',
        ],
        'A.4' => [
            'name'    => 'Entering data and updating graphs',
            'text'    => [
                'Enter the data soon after the session, while you can still fix a mistake. On a line graph the horizontal axis shows time, such as dates or sessions. The vertical axis shows the measure, such as responses per hour.',
                'A vertical line marks a change in the program, for example when treatment starts after baseline. Data points are not connected across that line.',
            ],
            'example' => 'Session 7 had 9 correct responses. You put a point above 7, at the height of 9, and connect it with session 6.',
        ],
        'A.5' => [
            'name'    => 'Describing behavior in observable, measurable terms',
            'text'    => [
                'A good description lets two people who watch the same session record the same thing. Write what the body does. Leave out feelings, intentions and labels.',
                'The same rule applies to the environment: "four children, loud music" says more than "a chaotic room".',
            ],
            'example' => 'Not observable: "Sam was aggressive". Observable: "Sam hit the table with an open hand three times".',
        ],
        'A.6' => [
            'name'    => 'Calculating and summarizing data',
            'text'    => ['You need three calculations. No calculator is allowed at the test center, but you get a small erasable board.'],
            'table'   => [
                ['Result', 'Formula', 'Example'],
                [
                    ['Rate', 'Count ÷ time', '24 responses ÷ 2 hours = 12 per hour'],
                    ['Percentage', 'Correct ÷ total × 100', '16 of 20 trials = 80%'],
                    ['Mean duration', 'Total duration ÷ number of occurrences', '3 tantrums, 18 minutes in total = 6 minutes'],
                ],
            ],
            'example' => 'A session lasts 90 minutes and a behavior happens 6 times. 90 minutes is 1.5 hours, and 6 ÷ 1.5 = 4 responses per hour. Change minutes to hours before you divide.',
        ],
        'A.7' => [
            'name'    => 'Identifying trends in graphs',
            'text'    => [
                'The trend is the overall direction of the data: increasing, decreasing or none. Look at the whole path and not at the last two points.',
                'Two other words help you describe a graph. Level is how high the points are. Variability is how much they jump up and down.',
            ],
            'example' => 'Points at 12, 10, 11, 8, 7 and 5 show a decreasing trend, even though one session went up.',
        ],
        'A.8' => [
            'name'    => 'Risks of unreliable data and poor procedural fidelity',
            'text'    => [
                'Data that is late, guessed or incomplete can make a supervisor stop a program that works, or keep one that doesn\'t.',
                'Procedural fidelity means running the plan as it is written. If steps are skipped, nobody can tell whether the plan failed or was never really used.',
            ],
            'example' => 'You forgot to record during play. Don\'t fill the sheet from memory. Leave it blank, note why, and tell your supervisor.',
        ],
    ],

    'mixups' => [
        'Latency or inter-response time?' => 'Latency starts with an instruction. IRT starts with the end of the last response.',
        'Frequency or rate?'              => 'Frequency is only a count. Rate is a count with time, so sessions of different lengths can be compared.',
        'Partial or whole interval?'      => 'Partial counts too much, whole counts too little. For a behavior you want to reduce, partial interval is the safer choice, because it doesn\'t hide the behavior.',
    ],
];
