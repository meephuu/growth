<?php
$result['title'] = 'Add task';

$result['css'] = <<<EOT
    <style>

    </style>
EOT;

$result['js'] = <<<EOT
    function onRespond(result) {
        console.log(result);
        if (result.success) {
            if (result.redirect) {
                location.href = result.redirect;
            }
        }
        else {
            toggleInvalidField('AddTaskForm', result)
        } 
    }
EOT;

$action_url = full_url('board/add-task-submit');

$result['body'] = <<<EOT
    
<form id="AddTaskForm" method="post" action="{$action_url}" onsubmit="ajaxPost(this, onRespond);event.preventDefault();">
    <div id="TaskNameDiv" class="mb-3">
        <label for="TaskName" class="form-label">Task name</label>
        <input type="text" class="form-control" id="TaskName" name="TaskName">
        <div class="invalid-feedback">Invalid task name</div>
    </div>
    <div id="DueDateDiv" class="mb-3">
        <label for="DueDate" class="form-label">Due date</label>
        <input type="date" class="form-control" id="DueDate" name="DueDate">
    </div>
    <div id="LabelDiv" class="mb-3">
        <label for="LabelID" class="form-label">Label</label>
        <select class="form-select" aria-label="Default select example" id="LabelID" name="LabelID">
            <option selected value="0">None</option>
            <option value="1">Red</option>
            <option value="2">Orange</option>
            <option value="3">Yellow</option>
            <option value="4">Green</option>
            <option value="5">Blue</option>
            <option value="6">Purple</option>
        </select>
    </div>
    <!-- <div id="ListIDDiv" class="mb-3">
        <label for="ListID" class="form-label">List</label>
        <select class="form-select" aria-label="Default select example" id="ListID" name="ListID">
            <option selected value="0">Select List</option>
            <option value="1">To Do List</option>
            <option value="2">Inprogress</option>
            <option value="3">Completed</option>
        </select>
        <div class="invalid-feedback">Invalid task name</div>
    </div> -->
    <div class="mb-3 text-center">
        <button type="submit" class="btn btn-primary full-width-button w-25">+ Add</button>
    </div>
</form>
            
EOT;

?>
