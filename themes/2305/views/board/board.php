<?php
$title = 'Board';

$theme_url = THEME_URL;

$css = <<<EOT

        <link rel="stylesheet" type="text/css" href="{$theme_url}/css/dragula.min.css">
        <style>
            
            .my-list {
                background-color: #ffffff;
            }

            .card-header {
                color: black !important;
                border: 0;
                padding-bottom: 0;
            }

            .card-body {
                color: black !important;
            }

            .planted-card {
                background-color: #00000011;
            }

            .my-card {
                border: 0;
                border-radius: 0px;
            }

            .my-card-1 {
                border-left: 20px solid #ea2525;
            }

            .my-card-2 {
                border-left: 20px solid #ff6e00;
            }

            .my-card-3 {
                border-left: 20px solid #f1b138;
            }

            .my-card-4 {
                border-left: 20px solid #3ecb37;
            }

            .my-card-5 {
                border-left: 20px solid #4720f5;
            }

            .my-card-6 {
                border-left: 20px solid #e105f1;
            }

            .cursor-grab {
                cursor: -webkit-grab;
                cursor: grab;
            }

            .tasks {
                min-height: 450px;
            }

            #in-progress {
                min-height: 512px;
            }

            #completed-list {
                min-height: 580px;
            }

            #completed {
                min-height: 50px;
            }


            #planted {
                min-height: 0;
            }

            .h5 {
                font-family: DM Sans;
                text-align: center;
            }

            .bg-fade {
                background-color: #ffffffbb;
                border: 0;
            }

            .bg-transparent {
                background-color: #ffffff00;
            }

            canvas#canvas, .my-card {
                touch-action: none;
            }


        </style>
EOT;

$add_task_url = full_url('board/add-task');
$edit_task_url = full_url('board/edit-task/');
$move_task_url = full_url('board/move-task/');
$get_tree_url = full_url('board/get-tree/');
$plant_tree_url = full_url('board/plant-tree/');
$place_seed_url = full_url('board/place-seed/');

$js = <<<EOT
    <script>
        const THEME_URL = '{$theme_url}';
        let getTreeUrl =  '{$get_tree_url}';
        let plantTreeUrl =  '{$plant_tree_url}';
        let placeSeedUrl =  '{$place_seed_url}';
    </script>

    <script src="{$theme_url}js/bootstrap-detect-breakpoint.js"></script>
    <script src="{$theme_url}js/dragula.js"></script>
    <script>let maxCanvasWidth = 570;</script>
    <script src="{$theme_url}js/canvas.js"></script>

        <script>
          let drake = dragula([
            document.querySelector('#to-do-list'),
            document.querySelector('#in-progress'),
            document.querySelector('#completed')
          ]);

          drake.on('drop', function(element, target, source, sibling) {
            console.log(element, target, source, sibling);
            let siblingId = 0;
            if (sibling) {
                siblingId = sibling.id;
            }
            location.href = '{$move_task_url}' + element.id + '/' + target.id + '/' + source.id + '/' + siblingId;
            // let link = '{$move_task_url}' + element.id + '/' + target.id + '/' + source.id + '/' + siblingId;
            // ajaxGet(link, reloadTree)
          });

          window.addEventListener('resize', updateBoardLayout);
          window.addEventListener('orientationchange', updateBoardLayout);

        
          updateBoardLayout();


          function updateBoardLayout() {
            const currentBreakpoint = bootstrapDetectBreakpoint();
            const boardRow = document.getElementById("board-row");
            let firstElement = boardRow.firstElementChild;
            let lastElement = boardRow.lastElementChild;
            if (currentBreakpoint.name == 'xs' || currentBreakpoint.name == 'sm' || currentBreakpoint.name == 'md' || currentBreakpoint.name == 'lg') {
                if (lastElement.id == 'platform') {
                    boardRow.insertBefore(lastElement, boardRow.children[0]);
                }
                maxCanvasWidth = 0;
            }
            else {
                if (firstElement.id == 'platform') {
                    lastElement.parentNode.insertBefore(firstElement, lastElement.nextSibling);
                }
                maxCanvasWidth = 570;
            }
            resizeCanvas();
          }

          function loadAddTaskForm() {
            blockUI();
            ajaxGet('{$add_task_url}', onAddTaskFormLoaded);
          }

          function onAddTaskFormLoaded(result) {
            showAddTaskBox(result.title, result.body);
            document.head.innerHTML += result.css;
            let newScript = document.createElement('script');
            let inlineScript = document.createTextNode(result.js);
            newScript.appendChild(inlineScript); 
            document.body.appendChild(newScript);
            unblockUI();
          }

          const addTaskBox = new bootstrap.Modal('#AddTaskBox')
          function showAddTaskBox(title, body) {
            document.getElementById('AddTaskBoxTitle').innerHTML = title;
            document.getElementById('AddTaskBoxBody').innerHTML = body;
            addTaskBox.show();
          }

          // edit task
          
          function loadEditTaskForm(taskID) {
            blockUI();
            ajaxGet('{$edit_task_url}' + taskID, onEditTaskFormLoaded);
          }

          function onEditTaskFormLoaded(result) {
            // console.log(result); return;
            if (!result.success) {
                showAlertBox(result.title, result.body);
            }
            else {
                showEditTaskBox(result.title, result.body);
                document.head.innerHTML += result.css;
                let newScript = document.createElement('script');
                let inlineScript = document.createTextNode(result.js);
                newScript.appendChild(inlineScript); 
                document.body.appendChild(newScript);
            }
            unblockUI();
          }

          const editTaskBox = new bootstrap.Modal('#EditTaskBox')
          function showEditTaskBox(title, body) {
            document.getElementById('EditTaskBoxTitle').innerHTML = title;
            document.getElementById('EditTaskBoxBody').innerHTML = body;
            editTaskBox.show();
          }
        </script>
        

EOT;


$to_do_list_task_show = '';
for ($i = 0; $i < count($to_do_list_task_array); $i++) {
    if (empty($to_do_list_task_array[$i]->DueDate)) {
        $due_date_div = '';
    } else {
        $due_date = date_create($to_do_list_task_array[$i]->DueDate);
        $due_date_display = date_format($due_date, "M j");
        $due_date_div = <<<EOT
                <div class="text-right">
                    <small class="text-muted mb-1 d-inline-block">{$due_date_display}</small>
                </div>
EOT;
    }
    $to_do_list_task_show .= <<<EOT
            <!-- Start task -->
            <div class="card mb-2 cursor-grab my-card my-card-{$to_do_list_task_array[$i]->LabelID}" onclick="loadEditTaskForm({$to_do_list_task_array[$i]->TaskID})" id="{$to_do_list_task_array[$i]->TaskID}">
                <div class="card-body">
                    <p class="mb-0">{$to_do_list_task_array[$i]->TaskName}</p>
                    {$due_date_div}
                </div>
            </div>
            <!-- End task -->
EOT;
}

$in_progress_task_show = '';
for ($i = 0; $i < count($in_progress_task_array); $i++) {
    if (empty($in_progress_task_array[$i]->DueDate)) {
        $due_date_div = '';
    } else {
        $due_date = date_create($in_progress_task_array[$i]->DueDate);
        $due_date_display = date_format($due_date, "M j");
        $due_date_div = <<<EOT
                <div class="text-right">
                    <small class="text-muted mb-1 d-inline-block">{$due_date_display}</small>
                </div>
EOT;
    }
    $in_progress_task_show .= <<<EOT
            <!-- Start task -->
            <div class="card mb-2 cursor-grab my-card my-card-{$in_progress_task_array[$i]->LabelID}" onclick="loadEditTaskForm({$in_progress_task_array[$i]->TaskID})" id="{$in_progress_task_array[$i]->TaskID}">
                <div class="card-body">
                    <p class="mb-0">{$in_progress_task_array[$i]->TaskName}</p>
                    {$due_date_div}
                </div>
            </div>
            <!-- End task -->
EOT;
}

$completed_task_show = '';
for ($i = 0; $i < count($completed_task_array); $i++) {
    if (empty($completed_task_array[$i]->DueDate)) {
        $due_date_div = '';
    } else {
        $due_date = date_create($completed_task_array[$i]->DueDate);
        $due_date_display = date_format($due_date, "M j");
        $due_date_div = <<<EOT
                <div class="text-right">
                    <small class="text-muted mb-1 d-inline-block">{$due_date_display}</small>
                </div>
EOT;
    }
    $completed_task_show .= <<<EOT
            <!-- Start task -->
            <div class="card mb-2 cursor-grab my-card my-card-{$completed_task_array[$i]->LabelID}" onclick="loadEditTaskForm({$completed_task_array[$i]->TaskID})" id="{$completed_task_array[$i]->TaskID}">
                <div class="card-body">
                    <p class="mb-0">{$completed_task_array[$i]->TaskName}</p>
                    {$due_date_div}
                </div>
            </div>
            <!-- End task -->
EOT;
}

$planted_task_show = '';
for ($i = 0; $i < count($planted_task_array); $i++) {
    if (empty($planted_task_array[$i]->DueDate)) {
        $due_date_div = '';
    } else {
        $due_date = date_create($planted_task_array[$i]->DueDate);
        $due_date_display = date_format($due_date, "M j");
        $due_date_div = <<<EOT
                <div class="text-right">
                    <small class="text-muted mb-1 d-inline-block">{$due_date_display}</small>
                </div>
EOT;
    }
    $planted_task_show .= <<<EOT
            <!-- Start task -->
            <div class="card planted-card mb-2 cursor-grab my-card my-card-{$planted_task_array[$i]->LabelID}" onclick="loadEditTaskForm({$planted_task_array[$i]->TaskID})" id="{$planted_task_array[$i]->TaskID}">
                <div class="card-body">
                    <p class="mb-0">{$planted_task_array[$i]->TaskName}</p>
                    {$due_date_div}
                </div>
            </div>
            <!-- End task -->
EOT;
}


$content = <<<EOT

    <div class="container py-5">
        <div class="row" id="board-row">
            <!-- Start lane -->
            <div class="col-12 col-md-4 col-xl-2">
                <div class="card mb-3 my-list bg-fade">
                    <div class="card-header bg-transparent">
                        <h3 class="card-title h5 mb-1">To Do List</h3>
                    </div>
                    <div class="card-body">
                        <div class="tasks" id="to-do-list">
                            {$to_do_list_task_show}
                        </div>
                        <div class="btn btn-primary btn-block w-100 rounded-button mt-4" onclick="loadAddTaskForm()">+ Add task</div>
                    </div>
                </div>
            </div>
            <!-- End lane -->
    
            <!-- Start lane -->
            <div class="col-12 col-md-4 col-xl-2">
                <div class="card mb-3 bg-fade">
                    <div class="card-header bg-transparent ">
                        <h3 class="card-title h5 mb-1">In Progress</h3>
                    </div>
                    <div class="card-body">
                        <div class="tasks" id="in-progress">
                            {$in_progress_task_show}
                        </div>
                    </div>
                </div>
            </div>
            <!-- End lane -->
    
            <!-- Start lane -->
            <div class="col-12 col-md-4 col-xl-2">
                <div class="card mb-3 bg-fade" id="completed-list">
                    <div class="card-header bg-transparent">
                        <h3 class="card-title h5 mb-1">Completed</h3>
                    </div>
                    <div class="card-body">
                        <div class="tasks" id="completed">
                            {$completed_task_show}

                            <!-- Start task 
                            <div class="card mb-3 cursor-grab my-card my-card-5">
                                <div class="card-body">
                                    <p class="mb-0">งานที่ 1</p>
                                    <div class="text-right">
                                        <small class="text-muted mb-1 d-inline-block">Aug 24</small>
                                    </div>
                                </div>
                            </div>
                            End task-->

                        </div>

                        <div class="tasks" id="planted">
                            {$planted_task_show}

                            <!--
                            <div class="card mb-2 cursor-grab my-card my-card-5">
                                <div class="card-body">
                                    <p class="mb-0">งานที่ 1</p>
                                    <div class="text-right">
                                        <small class="text-muted mb-1 d-inline-block">Aug 24</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-2 cursor-grab my-card my-card-5">
                                <div class="card-body">
                                    <p class="mb-0">งานที่ 2</p>
                                    <div class="text-right">
                                        <small class="text-muted mb-1 d-inline-block">Aug 24</small>
                                    </div>
                                </div>
                            </div>
                            -->


                        </div>
                    </div>
                </div>
            </div>
            <!-- End lane -->

            <div class="col-12 col-md-12 col-xl-6 p-0 text-center" id="platform">
                <canvas id="canvas"></canvas>
            </div>
        </div>
    </div>
        
    <div id="AddTaskBox" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="AddTaskBoxTitle" class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="AddTaskBoxBody"></p>
                </div>
            </div>
        </div>
    </div>

    <div id="EditTaskBox" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="EditTaskBoxTitle" class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="EditTaskBoxBody"></p>
                </div>
            </div>
        </div>
    </div>

EOT;

require_once(THEME_PATH . 'templates/front-end.php');
