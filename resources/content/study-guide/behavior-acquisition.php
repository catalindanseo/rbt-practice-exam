<?php

return [
    'description' => 'RBT behavior acquisition study guide: reinforcement schedules, discrete trials, chaining, prompting, shaping and token economies, with examples.',

    'intro' => 'This is the largest area of the exam. It covers how new skills are taught: what happens after a response, how help is given and removed, and how the skill lasts outside the session.',

    'tasks' => [
        'C.1' => [
            'name'    => 'Positive and negative reinforcement',
            'text'    => [
                'Reinforcement always means that the behavior happens more often in the future. "Positive" means that something is added after the behavior. "Negative" means that something is taken away. The words don\'t mean good and bad.',
                'Reinforcement works best when it is immediate, depends on the behavior, and is strong and varied enough to keep the learner interested. The schedule says how often it is given.',
            ],
            'table'   => [
                ['Schedule', 'Reinforcement after', 'Example'],
                [
                    ['Continuous (FR1)', 'Every correct response', 'A token for every correct answer. Good for new skills'],
                    ['Fixed ratio (FR)', 'A set number of responses', 'After every 5 responses'],
                    ['Variable ratio (VR)', 'A number that changes around an average', 'After 3, 7, 5 responses'],
                    ['Fixed interval (FI)', 'The first response after a set time', 'The first response after 2 minutes'],
                    ['Variable interval (VI)', 'The first response after a time that changes around an average', 'The first response after about 2 minutes'],
                ],
            ],
            'example' => 'Nora asks for a break and the worksheet is taken away. She asks for breaks more often. Something was removed and the behavior increased: negative reinforcement.',
        ],
        'C.2' => [
            'name'    => 'Conditioned reinforcers',
            'text'    => [
                'Food, water and warmth work without learning. They are unconditioned reinforcers. Praise, money, stickers and tokens become reinforcers when they are paired many times with something that already works. They are conditioned reinforcers.',
                'If a conditioned reinforcer gets weak, pair it again.',
            ],
            'example' => 'Each time Ben gets a piece of apple, you also say "Great job!". After many pairings, the praise alone keeps his behavior going.',
        ],
        'C.3' => [
            'name'    => 'Discrete-trial teaching',
            'text'    => [
                'Discrete-trial teaching (DTT) breaks learning into short, clear trials. Each one has the same order: instruction, response, consequence, and a short pause before the next trial. A prompt can be given after the instruction.',
                'It gives many chances to practice, usually at a table and led by the technician. Skills often need extra work to generalize.',
            ],
            'example' => '"Touch blue." Leo touches the blue card. "Yes, blue!" and a token. Three seconds later you start the next trial.',
        ],
        'C.4' => [
            'name'    => 'Naturalistic teaching',
            'text'    => [
                'Naturalistic teaching happens during play, meals and other everyday activities. It follows what the learner wants at that moment, and the reinforcer belongs to the activity.',
                'In incidental teaching the learner starts. You arrange the situation, wait until the learner shows interest, ask for a little more language, then give the item.',
            ],
            'example' => 'Ella reaches for the bubbles on the shelf. You wait. She says "bubbles", and you blow them. The bubbles are the reinforcer.',
        ],
        'C.5' => [
            'name'    => 'Task analysis and chaining',
            'text'    => [
                'A task analysis lists the steps of a longer skill, such as washing hands. Chaining teaches the steps so that they become one routine.',
            ],
            'table'   => [
                ['Procedure', 'What the learner does first', 'Why use it'],
                [
                    ['Forward chaining', 'The first step alone. You help with the rest', 'The first steps are easy'],
                    ['Backward chaining', 'The last step alone. You help with everything before it', 'Every attempt ends with the finished task'],
                    ['Total task presentation', 'Every step, each time, with help where needed', 'The learner already knows many steps'],
                ],
            ],
            'example' => 'You help Mia put on her coat, and she pulls the zipper up alone. When she can do that, she does the last two steps alone. This is backward chaining.',
        ],
        'C.6' => [
            'name'    => 'Discrimination training',
            'text'    => [
                'Discrimination means responding differently to different things. A response is reinforced when one stimulus is present (the SD) and not reinforced when it is absent (the S-delta).',
                'Change the position of the items between trials. Otherwise the learner may learn "the left card" and not "red".',
            ],
            'example' => 'With a red and a green card on the table you say "Touch red". Touching red earns a token. Touching green does not.',
        ],
        'C.7' => [
            'name'    => 'Prompting and prompt fading',
            'text'    => [
                'A prompt is extra help that makes the right response more likely. Response prompts act on the learner\'s response: verbal, gestural, model or physical. Stimulus prompts change the material, for example a bigger correct card.',
                'Every prompt must be faded, so that the learner responds to the natural cue. If help stays too long, the learner waits for it. That is prompt dependence.',
            ],
            'table'   => [
                ['Procedure', 'How it works', 'Good to know'],
                [
                    ['Most-to-least', 'Start with the most help and reduce it', 'Few errors with a new skill'],
                    ['Least-to-most', 'Start with little help and add more only if needed', 'Gives the learner a chance to respond alone'],
                    ['Time delay', 'Wait a little longer before each prompt', 'The first trials can use a zero-second delay'],
                    ['Stimulus fading', 'Slowly remove the highlight from the material', 'Such as tracing lines that get lighter'],
                    ['Errorless teaching', 'Prompt right away, so that mistakes almost never happen', 'Used when errors upset the learner'],
                ],
            ],
            'example' => 'You ask "What color?" and say "blue" at once. Later you wait two seconds, then four. One day Omar says "blue" before you do.',
        ],
        'C.8' => [
            'name'    => 'Generalization',
            'text'    => [
                'A skill is useful when it also works with other people, in other places and with other materials. That is stimulus generalization. Plan for it from the start and don\'t just hope for it.',
                'Response generalization is different: the learner finds new ways to reach the same result, such as saying "hey" after learning "hello".',
            ],
            'example' => 'Omar learned to greet you. Now he practices with his teacher at school and with a neighbor at the park.',
        ],
        'C.9' => [
            'name'    => 'Acquisition and maintenance',
            'text'    => [
                'Acquisition is the phase of learning a new skill, with many trials, prompts and frequent reinforcement. Maintenance comes after mastery. You check the skill from time to time, with less reinforcement, so that it doesn\'t fade.',
            ],
            'table'   => [
                ['', 'Acquisition', 'Maintenance'],
                [
                    ['Skill', 'New', 'Mastered'],
                    ['Practice', 'Many trials in each session', 'A check now and then'],
                    ['Reinforcement', 'Often, at first after every response', 'Less often, closer to daily life'],
                ],
            ],
            'example' => 'Eva mastered tying her shoes last month. Now you check it once a week.',
        ],
        'C.10' => [
            'name'    => 'Shaping',
            'text'    => [
                'Shaping builds a new response by reinforcing steps that get closer to it, called successive approximations. When one step is stable, only the next one is reinforced.',
                'It is useful when the learner can\'t do the target response yet and there is nothing complete to prompt.',
            ],
            'example' => 'For "ball" you first accept "b", then only "ba", and in the end only "ball".',
        ],
        'C.11' => [
            'name'    => 'Token economies',
            'text'    => [
                'The learner earns tokens for target behaviors and trades them for something they want. The tokens are conditioned reinforcers. The things they buy are backup reinforcers.',
                'Before you start, everyone should know which behaviors earn tokens, what the prices are, and when the learner can trade.',
            ],
            'example' => 'Five stars buy ten minutes of tablet time. The stars are the tokens and the tablet time is the backup reinforcer.',
        ],
    ],

    'mixups' => [
        'Negative reinforcement or punishment?' => 'Look at the future behavior. If it increases, it is reinforcement, even when something was taken away.',
        'Shaping or chaining?'                  => 'Shaping makes one response better. Chaining links several responses that make a longer task.',
        'Ratio or interval?'                    => 'Ratio counts responses. Interval looks at time, and still needs a response.',
        'Backward or forward chaining?'         => 'The name says which step the learner does alone first: the last one or the first one.',
    ],
];
