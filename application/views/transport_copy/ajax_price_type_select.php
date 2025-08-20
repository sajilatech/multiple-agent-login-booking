<?php if (!empty($price_type_select)) { ?>
    <select   onChange="ajax_price_type(this.value, '<?= site_url('transport/price_type_selection') ?>', 'divPrice2', 'price');">
        <?php foreach ($price_type_select as $select) { ?>
            <option value="<?= htmlspecialchars($select['type']); ?>">
                <?= htmlspecialchars($select['type']); ?>
            </option>
        <?php } ?>
    </select>
<?php } ?>
<div class="mb-3">
                                <div id="divPrice2"></div>
                            </div>

