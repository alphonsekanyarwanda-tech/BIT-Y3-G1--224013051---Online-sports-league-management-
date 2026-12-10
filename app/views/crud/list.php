
<?php if ($this->entity() === 'Match'): ?>

    <form method="GET" action="index.php" class="search-form">
        <input type="hidden" name="route" value="matches">

        <input
            type="search"
            name="search"
            placeholder="Search by team or league name..."
            value="<?= e($search ?? '') ?>"
        >

        <button type="submit">Search</button>

        <a class="button secondary" href="index.php?route=matches">
            Clear
        </a>
    </form>

<?php endif; ?>

<div class="actions">

    <?php if (is_admin()): ?>
        <a class="button"
           href="index.php?route=<?= strtolower($this->entity()) ?>_create">
            + Add <?= e($this->entity()) ?>
        </a>
    <?php endif; ?>

    <?php if ($this->entity() === 'Match'): ?>
        <button type="button" id="loadResults" class="secondary">
            Fetch Results
        </button>
    <?php endif; ?>

</div>

<?php if (!$rows): ?>

    <div class="panel">
        No records found.
    </div>

<?php else: ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>

                    <?php if ($this->entity() === 'Team'): ?>
                        <th>Team</th>
                        <th>Coach</th>
                        <th>Home ground</th>

                    <?php elseif ($this->entity() === 'League'): ?>
                        <th>League</th>
                        <th>Season</th>
                        <th>Start</th>
                        <th>End</th>

                    <?php else: ?>
                        <th>League</th>
                        <th>Home team</th>
                        <th>Away team</th>
                        <th>Date</th>
                        <th>Score</th>
                    <?php endif; ?>

                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>

                        <?php if ($this->entity() === 'Team'): ?>

                            <td><?= e($r['name']) ?></td>
                            <td><?= e($r['coach']) ?></td>
                            <td><?= e($r['home_ground']) ?></td>

                        <?php elseif ($this->entity() === 'League'): ?>

                            <td><?= e($r['name']) ?></td>
                            <td><?= e($r['season']) ?></td>
                            <td><?= e($r['start_date']) ?></td>
                            <td><?= e($r['end_date']) ?></td>

                        <?php else: ?>

                            <td><?= e($r['league_name']) ?></td>
                            <td><?= e($r['home_name']) ?></td>
                            <td><?= e($r['away_name']) ?></td>
                            <td><?= e($r['match_date']) ?></td>
                            <td>
                                <?= e($r['home_score'] ?? '—') ?>
                                -
                                <?= e($r['away_score'] ?? '—') ?>
                            </td>

                        <?php endif; ?>

                        <td>
                            <?php if (is_admin()): ?>

                                <a href="index.php?route=<?= strtolower($this->entity()) ?>_edit&id=<?= (int)$r[$this->pk] ?>">
                                    Edit
                                </a>

                                <form class="inline"
                                      method="post"
                                      action="index.php?route=<?= strtolower($this->entity()) ?>_delete"
                                      data-confirm="Delete this record?">

                                    <?= csrf_field() ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$r[$this->pk] ?>">

                                    <button class="danger small">
                                        Delete
                                    </button>
                                </form>

                            <?php else: ?>

                                View only

                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php if ($this->entity() === 'Match'): ?>

    <div class="panel">
        <h3>Match Results from JSON API</h3>
        <p id="apiStatus">Click Fetch Results to load match data.</p>
        <div id="apiResults"></div>
    </div>

<?php endif; ?>
