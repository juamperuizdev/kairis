<?php if (!empty($pager)): ?>

    <?php $pager->setSurroundCount(2) ?>

    <nav class="pagination is-centered is-dark is-small" role="navigation" aria-label="pagination">

        <?php if ($pager->hasPreviousPage()) : ?>

            <a class="pagination-previous pagination-link" aria-label="<?= lang('Pager.next') ?>" data-ci-pagination-page="<?= $pager->getPreviousPageNumber() ?>">Anterior</a>

        <?php endif ?>

        <?php if ($pager->hasNextPage()) : ?>

            <a class="pagination-next pagination-link" aria-label="<?= lang('Pager.next') ?>" data-ci-pagination-page="<?= $pager->getNextPageNumber() ?>">Siguiente</span></a>

        <?php endif ?>

        <ul class="pagination-list">

            <?php foreach ($pager->links() as $link): ?>

                <li>
                    <a class="pagination-link <?= $link['active'] ? 'is-current' : '' ?>" data-ci-pagination-page="<?= $link['title'] ?>"><?= $link['title'] ?></a>
                </li>

            <?php endforeach ?>

        </ul>

    </nav>

<?php endif; ?>