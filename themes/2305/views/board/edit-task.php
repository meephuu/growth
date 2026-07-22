<?php
$result['title'] = 'Edit task';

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

$action_url = full_url('board/edit-task-submit');
$delete_url = full_url('board/delete-task/' . $task->TaskID);

$list_selected1 = $list_selected2 = $list_selected3 = '';

if($task->ListID == 1) {
    $list_selected1 = ' selected';
}
else if($task->ListID == 2) {
    $list_selected2 = ' selected';
}
else if($task->ListID == 3) {
    $list_selected3 = ' selected';
}

$label_selected1 = $label_selected2 = $label_selected3 = $label_selected4 = $label_selected5 = $label_selected6 ='';

if($task->LabelID == 1) {
    $label_selected1 = ' selected';
}
else if($task->LabelID == 2) {
    $label_selected2 = ' selected';
}
else if($task->LabelID == 3) {
    $label_selected3 = ' selected';
}
else if($task->LabelID == 4) {
    $label_selected4 = ' selected';
}
else if($task->LabelID == 5) {
    $label_selected5 = ' selected';
}
else if($task->LabelID == 6) {
    $label_selected6 = ' selected';
}

$result['body'] = <<<EOT
    
<form id="EditTaskForm" method="post" action="{$action_url}" onsubmit="ajaxPost(this, onRespond);event.preventDefault();">
    <input type="hidden" name="TaskID" value="{$task->TaskID}">
    <div id="TaskNameDiv" class="mb-3">
        <label for="TaskName" class="form-label">Task name</label>
        <input type="text" class="form-control" id="TaskName" name="TaskName" value="{$task->TaskName}">
        <div class="invalid-feedback">Invalid task name</div>
    </div>
    <div id="DueDateDiv" class="mb-3">
        <label for="DueDate" class="form-label">Due date</label>
        <input type="date" class="form-control" id="DueDate" name="DueDate" value="{$task->DueDate}"> <!-- TODO: เปลี่ยนรูปแบบวันที่ -->
    </div>
    <div id="LabelDiv" class="mb-3">
        <label for="LabelID" class="form-label">Label</label>
        <select class="form-select" aria-label="Default select example" id="LabelID" name="LabelID">
            <option selected value="0">None</option>
            <option value="1"{$label_selected1}>Red</option>
            <option value="2"{$label_selected2}>Orange</option>
            <option value="3"{$label_selected3}>Yellow</option>
            <option value="4"{$label_selected4}>Green</option>
            <option value="5"{$label_selected5}>Blue</option>
            <option value="6"{$label_selected6}>Purple</option>
        </select>
    </div>
<!--    <div id="ListIDDiv" class="mb-3">
        <label for="ListID" class="form-label">List</label>
        <select class="form-select" aria-label="Default select example" id="ListID" name="ListID">
            <option value="1"{$list_selected1}>To Do List</option>
            <option value="2"{$list_selected2}>Inprogress</option>
            <option value="3"{$list_selected3}>Completed</option>
        </select>
        <div class="invalid-feedback">Invalid task name</div>
    </div> -->
    <div class="mb-3 text-center">
        <button type="submit" class="btn btn-primary full-width-button w-25">Save</button>
        <a class="btn btn-success full-width-button w-25" href="javascript:showConfirmBox('Confirm', 'Are you sure to delete this task?', '{$delete_url}')" role="button" style="color: white;">Delete</a>
    </div>
</form>
            
EOT;

?>
