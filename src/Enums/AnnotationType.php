<?php

namespace Algebrakit\SDK\Enums;

enum AnnotationType: string
{
    case HINT = 'HINT';
    case ERROR_FEEDBACK = 'ERROR_FEEDBACK';
    case INPUT_EXPRESSION = 'INPUT_EXPRESSION';
    case SELECTED_OPTIONS = 'SELECTED_OPTIONS';
    case INPUT = 'INPUT';
    /** The next step after a correct but unfinished input. */
    case NEXT_STEP = 'NEXT_STEP';
    /** This version of the SDK doesn't know the annotation type. */
    case UNKNOWN = 'UNKNOWN';
}