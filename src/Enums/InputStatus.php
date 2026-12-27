<?php

namespace Algebrakit\SDK\Enums;

/**
 * The engine's result for a single input. More detailed than ExerciseStatus, which is the status of the whole interaction.
 */
enum InputStatus: string
{
    case FINISHED = 'FINISHED';
    case CORRECT = 'CORRECT';
    case MISSING_STEP = 'MISSING_STEP';
    case UNKNOWN_STEP = 'UNKNOWN_STEP';
    case USER_DEFINITION = 'USER_DEFINITION';
    case TRUE_EXPRESSION = 'TRUE_EXPRESSION';
    case FALSE_EXPRESSION = 'FALSE_EXPRESSION';
    case ERROR = 'ERROR';
    case NO_MATCH = 'NO_MATCH';
    case PARSE_ERROR = 'PARSE_ERROR';
    case STRATEGY_ERROR = 'STRATEGY_ERROR';
    case ASSESSMENT_SUBMITTED = 'ASSESSMENT_SUBMITTED';
    case REDACTED = 'REDACTED';
    /** The result is unknown, or this version of the SDK doesn't know the value. */
    case UNKNOWN = 'UNKNOWN';
}
