<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Base</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .selected {
            background-color: #ffff99 !important;
        }
        .table-container {
            height: 300px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">База знаний</h1>
        
        <?php
        $topics = [
            'Тема 1' => [
                'Подтема 1.1',
                'Подтема 1.2',
                'Подтема 1.3'
            ],
            'Тема 2' => [
                'Подтема 2.1',
                'Подтема 2.2',
                'Подтема 2.3'
            ]
        ];
        
        $selectedTopic = $_GET['topic'] ?? 'Тема 1';
        $selectedSubtopic = $_GET['subtopic'] ?? 'Подтема 1.1';
        
        if (!array_key_exists($selectedTopic, $topics)) {
            $selectedTopic = array_key_first($topics);
            $selectedSubtopic = $topics[$selectedTopic][0];
        }
        
        if (!in_array($selectedSubtopic, $topics[$selectedTopic])) {
            $selectedSubtopic = $topics[$selectedTopic][0];
        }
        ?>
        
        <div class="row">
            <div class="col-md-12 table-container">
                <table class="table table-bordered table-hover table-fixed">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 30%">Тема</th>
                            <th style="width: 30%">Подтема</th>
                            <th class="content-column">Содержимое</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $first = true;
                        foreach ($topics as $topic => $subtopics): 
                        ?>
                        <tr>
                            <td class="<?= $topic == $selectedTopic ? 'selected' : '' ?>">
                                <a href="?topic=<?= urlencode($topic) ?>&subtopic=<?= urlencode($subtopics[0]) ?>">
                                    <?= $topic ?>
                                </a>
                            </td>
                            
                            <td class="subtopic-column">
                                <?php foreach ($subtopics as $subtopic): ?>
                                    <div class="<?= ($topic == $selectedTopic && $subtopic == $selectedSubtopic) ? 'selected' : '' ?>">
                                        <a href="?topic=<?= urlencode($topic) ?>&subtopic=<?= urlencode($subtopic) ?>">
                                            <?= $subtopic ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </td>
                            
                            <?php if ($first): ?>
                                <td class="content-area" rowspan="<?= count($topics) ?>">
                                    Некий текст, привязанный к <?= $selectedSubtopic ?>
                                </td>
                            <?php 
                                $first = false;
                            endif; 
                            ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>