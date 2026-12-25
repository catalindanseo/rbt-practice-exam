<?php

/*
|--------------------------------------------------------------------------
| Flashcards
|--------------------------------------------------------------------------
|
| Key terms by content area. The keys are App\Enums\ExamDomain values.
|
*/

return [
    'data-collection' => [
        'Frequency' => 'How many times a behavior occurs.',
        'Rate' => 'Frequency divided by time, such as 6 responses per hour.',
        'Duration' => 'How long a behavior lasts from start to end.',
        'Latency' => 'The time between an instruction and the start of the response.',
        'Inter-response time (IRT)' => 'The time between the end of one response and the start of the next.',
        'Partial interval recording' => 'Score the interval if the behavior happens at any point in it. It tends to overestimate behavior.',
        'Whole interval recording' => 'Score the interval only if the behavior lasts all of it. It tends to underestimate behavior.',
        'Momentary time sampling' => 'Score only whether the behavior is happening at the moment the interval ends.',
        'Permanent product' => 'Measuring the lasting result of a behavior, such as completed worksheets.',
        'Procedural fidelity' => 'How closely a procedure is carried out as it was written.',
    ],
    'behavior-assessment' => [
        'Preference assessment' => 'A procedure that identifies items or activities likely to work as reinforcers.',
        'Paired stimulus assessment' => 'Items are presented two at a time and the learner chooses one.',
        'MSWO' => 'Multiple stimulus without replacement: the chosen item is removed before the next choice.',
        'Free operant observation' => 'The learner has free access to items while engagement is timed.',
        'ABC data' => 'A record of the antecedent, the behavior and the consequence.',
        'Descriptive assessment' => 'Observing behavior and events as they naturally occur, without changing them.',
        'Functional analysis' => 'Arranging test conditions on purpose to find what maintains a behavior.',
    ],
    'behavior-acquisition' => [
        'Positive reinforcement' => 'Something is added after a behavior and the behavior increases.',
        'Negative reinforcement' => 'Something is removed after a behavior and the behavior increases.',
        'Conditioned reinforcer' => 'A stimulus that gained its value by being paired with other reinforcers.',
        'Discrete-trial teaching' => 'Structured trials with an instruction, a response, a consequence and a short pause.',
        'Incidental teaching' => 'Using the learner\'s own initiation in a natural activity as a chance to teach.',
        'Task analysis' => 'Breaking a complex skill into smaller teachable steps.',
        'Forward chaining' => 'Teaching the first step of a chain to mastery, then adding the next steps in order.',
        'Backward chaining' => 'Teaching the last step of a chain first, then the steps before it.',
        'Shaping' => 'Reinforcing responses that get closer and closer to the target behavior.',
        'Time delay' => 'Fading a prompt by increasing the time between the instruction and the prompt.',
        'Stimulus generalization' => 'The same response occurs with new people, places or materials.',
        'Token economy' => 'Tokens earned for target behaviors are exchanged for backup reinforcers.',
    ],
    'behavior-reduction' => [
        'Functions of behavior' => 'Attention, escape, access to tangibles, and automatic reinforcement.',
        'Noncontingent reinforcement (NCR)' => 'Delivering a reinforcer on a time schedule, independent of behavior.',
        'High-probability request sequence' => 'Several easy requests given right before a harder one.',
        'DRO' => 'Reinforcement when the target behavior has not occurred for a set time.',
        'DRA' => 'Reinforcement of an appropriate alternative to the problem behavior.',
        'DRI' => 'Reinforcement of a behavior that cannot happen together with the problem behavior.',
        'DRL' => 'Reinforcement of lower rates of a behavior that is acceptable but too frequent.',
        'Functional communication training (FCT)' => 'Teaching a communication response that gets the same reinforcer as the problem behavior.',
        'Extinction' => 'No longer delivering the reinforcer that maintains a behavior.',
        'Extinction burst' => 'A temporary increase in a behavior after extinction starts.',
        'Negative punishment' => 'Something is removed after a behavior and the behavior decreases.',
    ],
    'documentation-reporting' => [
        'Objective note' => 'A description of what was seen and heard, without opinions or guesses.',
        'Variables to report' => 'Illness, medication, sleep, visitors, relocation and schedule changes that may affect the client.',
        'Clinical direction' => 'Guidance from the supervisor. Ask for it before acting when you are unsure.',
        'Mandated reporting' => 'The legal duty to report suspected abuse or neglect without delay.',
    ],
    'ethics' => [
        'Core principles' => 'Benefit others; treat others with compassion, dignity and respect; behave with integrity; ensure competence.',
        'Supervision minimum' => 'At least 5% of monthly service hours, with at least two real-time contacts a month.',
        'Confidentiality' => 'Do not share information that could identify a client, even whether someone is a client.',
        'Multiple relationship' => 'Having a second role with a client or family, such as babysitter or friend.',
        'Scope of role' => 'RBTs deliver services under supervision. They do not design programs or practice independently.',
        'Cultural humility' => 'Being open and respectful, and learning about each client\'s values and practices.',
    ],
];
