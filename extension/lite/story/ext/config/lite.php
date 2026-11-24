<?php
$config->story->exportFields = '
    id, module, title, spec, keywords,
    pri, estimate, status,
    createdBy, createdDate, assignedTo, assignedDate, mailto,
    reviewedBy, reviewedDate,
    closedBy, closedDate, closedReason,
    editedBy, editedDate,
    childStories, linkStories, duplicateStory, files';

$config->story->dtable->defaultField = array('id', 'pri', 'title', 'createdBy', 'assignedTo', 'estimate', 'status', 'actions');

unset($config->story->dtable->fieldList['plan']);
unset($config->story->dtable->fieldList['source']);
unset($config->story->dtable->fieldList['sourceNote']);
unset($config->story->dtable->fieldList['stage']);
unset($config->story->dtable->fieldList['category']);
unset($config->story->dtable->fieldList['feedbackBy']);
unset($config->story->dtable->fieldList['notifyEmail']);
unset($config->story->dtable->fieldList['bugCount']);
unset($config->story->dtable->fieldList['caseCount']);
