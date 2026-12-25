<?php

return [
    'description' => 'RBT behavior reduction study guide: functions of behavior, DRO, DRA, DRI, DRL, extinction, punishment and crisis procedures, with examples.',

    'intro' => 'Problem behavior happens for a reason. This area asks you to recognize the reason, know the common interventions by name, and carry out a written plan. RBTs never create or change the plan on their own.',

    'tasks' => [
        'D.1' => [
            'name'    => 'Functions of behavior',
            'text'    => [
                'The function is what the behavior gets for the learner. The same behavior can have different functions, so look at what happens right before and right after it.',
            ],
            'table'   => [
                ['Function', 'What the learner gets', 'Clue in the question'],
                [
                    ['Attention', 'A reaction from other people', 'It happens when adults are busy, and someone reacts'],
                    ['Escape', 'A way out of something unpleasant', 'It follows a task, and the task goes away'],
                    ['Tangible', 'An item or activity', 'Something was taken away or refused, and then given'],
                    ['Automatic', 'The feeling itself', 'It also happens when the learner is alone'],
                ],
            ],
            'example' => 'Whenever math work comes out, Ivy throws her pencil and the work is taken away. The likely function is escape.',
        ],
        'D.2' => [
            'name'    => 'Antecedent interventions',
            'text'    => [
                'These interventions change what happens before the behavior, so that the learner has less reason for it.',
            ],
            'table'   => [
                ['Intervention', 'What you do'],
                [
                    ['Noncontingent reinforcement (NCR)', 'Give the reinforcer on a time schedule, whatever the learner does'],
                    ['High-probability request sequence', 'Ask for a few easy things, praise them, then quickly ask for the hard one'],
                    ['Demand fading', 'Start with very little work and slowly add more'],
                ],
            ],
            'example' => 'Attention every three minutes, whatever the learner is doing, is NCR. If attention came only after three minutes without the behavior, it would be DRO.',
        ],
        'D.3' => [
            'name'    => 'Differential reinforcement',
            'text'    => [
                'Differential reinforcement means that one kind of behavior is reinforced and the problem behavior is not. The letters say what earns the reinforcer.',
            ],
            'table'   => [
                ['Name', 'Reinforce', 'Example'],
                [
                    ['DRO (other)', 'The absence of the behavior for a set time', 'A token after five minutes without hitting'],
                    ['DRA (alternative)', 'An appropriate behavior in its place', 'Raising a hand in place of shouting'],
                    ['DRI (incompatible)', 'A behavior that can\'t happen at the same time', 'Sitting in place of running'],
                    ['DRL (low rates)', 'Fewer occurrences of an acceptable behavior', 'Five questions per lesson in place of twenty'],
                    ['FCT', 'A communication that gets the same reinforcer', 'Handing over a "help" card in place of screaming'],
                ],
            ],
            'example' => 'Omar screams when he needs help. You teach him to hand over a "help" card, and you help when he uses it. This is FCT, a form of DRA.',
        ],
        'D.4' => [
            'name'    => 'Extinction',
            'text'    => [
                'In extinction the reinforcer that kept the behavior going no longer follows it. What you do depends on the function, so extinction is not the same as ignoring.',
                'Use it only when it is in the written plan, together with teaching a better behavior.',
            ],
            'table'   => [
                ['Function', 'Extinction looks like'],
                [
                    ['Attention', 'No attention for the behavior'],
                    ['Escape', 'The task continues'],
                    ['Tangible', 'The item is not given'],
                ],
            ],
            'example' => 'Crying used to end the task. Now you keep the task going calmly while the learner cries. Ignoring the crying and removing the task would still reinforce it.',
        ],
        'D.5' => [
            'name'    => 'Positive and negative punishment',
            'text'    => [
                'Punishment means that the behavior happens less often in the future. Positive punishment adds something after the behavior. Negative punishment takes something away. Time-out and response cost are negative punishment.',
                'Procedures that use punishment or restrict a client must be in a documented plan, and your supervisor must first confirm that you are competent to use them.',
            ],
            'example' => 'After hitting, a learner loses five minutes of game time, and hitting decreases. This is response cost, a kind of negative punishment.',
        ],
        'D.6' => [
            'name'    => 'Side effects of extinction and punishment',
            'text'    => [
                'Side effects are expected. Knowing their names helps you stay calm, follow the plan and tell the supervisor.',
            ],
            'table'   => [
                ['Side effect', 'What you see'],
                [
                    ['Extinction burst', 'The behavior gets worse for a while after extinction starts'],
                    ['Response variation', 'The learner tries new ways to get the same thing'],
                    ['Resurgence', 'An old behavior returns when the newer one is no longer reinforced'],
                    ['Emotional responding', 'Crying, anger or aggression, in extinction and in punishment'],
                    ['Escape and avoidance', 'The learner stays away from the person or place linked with punishment'],
                ],
            ],
            'example' => 'On the first day of extinction the screaming gets louder. If someone gives in now, louder screaming is what gets reinforced.',
        ],
        'D.7' => [
            'name'    => 'Crisis and emergency procedures',
            'text'    => [
                'When someone can get hurt, safety comes first. Follow the crisis plan exactly as you were trained, get help, and tell your supervisor as soon as it is safe. Then write down what happened in objective words.',
                'Use physical procedures only if you are trained in them and they are in the plan.',
            ],
            'example' => 'A learner bangs their head hard on the wall. You follow the written crisis plan right away. Trying something new or waiting to see is never the right answer.',
        ],
    ],

    'mixups' => [
        'DRO or NCR?'                          => 'In DRO the reinforcer comes only if the behavior did not happen. In NCR it comes on time, whatever happened.',
        'DRA or DRI?'                          => 'In both you reinforce something else. In DRI the two behaviors can\'t physically happen together.',
        'Extinction or negative punishment?'   => 'Extinction stops giving what the behavior used to get. Negative punishment takes away something the learner already had.',
        'Extinction burst or resurgence?'      => 'A burst is the same behavior getting worse at the start. Resurgence is an old behavior that comes back later, when its replacement stops working.',
    ],
];
