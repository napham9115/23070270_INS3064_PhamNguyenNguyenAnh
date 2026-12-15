<?php
/**
 * Contact Manager - Homework 10 (INS3064)
 * contact_form.php : reusable form used by add.php and edit.php.
 *
 * Expected variables:
 *   $values      array  field => value (sticky values or database row)
 *   $errors      array  field => error message
 *   $action      string form target
 *   $submitLabel string button caption
 *   $hiddenId    int|null optional contact id sent on submit
 */
?>
<form class="contact-form" action="<?php echo e($action); ?>" method="post" novalidate>
    <?php if (isset($hiddenId) && $hiddenId !== null): ?>
        <input type="hidden" name="id" value="<?php echo (int) $hiddenId; ?>">
    <?php endif; ?>

    <div class="field<?php echo isset($errors['name']) ? ' has-error' : ''; ?>">
        <label for="name">Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" maxlength="100" required
               value="<?php echo e($values['name'] ?? ''); ?>"
               placeholder="e.g. Nguyen Van An">
        <?php if (isset($errors['name'])): ?><p class="error-msg"><?php echo e($errors['name']); ?></p><?php endif; ?>
    </div>

    <div class="field<?php echo isset($errors['email']) ? ' has-error' : ''; ?>">
        <label for="email">Email <span class="required">*</span></label>
        <input type="email" id="email" name="email" maxlength="150" required
               value="<?php echo e($values['email'] ?? ''); ?>"
               placeholder="name@example.com">
        <?php if (isset($errors['email'])): ?><p class="error-msg"><?php echo e($errors['email']); ?></p><?php endif; ?>
    </div>

    <div class="field-row">
        <div class="field<?php echo isset($errors['phone']) ? ' has-error' : ''; ?>">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" maxlength="20"
                   value="<?php echo e($values['phone'] ?? ''); ?>"
                   placeholder="0912345678">
            <?php if (isset($errors['phone'])): ?><p class="error-msg"><?php echo e($errors['phone']); ?></p><?php endif; ?>
        </div>

        <div class="field<?php echo isset($errors['group_name']) ? ' has-error' : ''; ?>">
            <label for="group_name">Group</label>
            <select id="group_name" name="group_name">
                <?php foreach (GROUP_OPTIONS as $option): ?>
                    <option value="<?php echo e($option); ?>"
                        <?php echo ($values['group_name'] ?? '') === $option ? 'selected' : ''; ?>>
                        <?php echo e($option); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['group_name'])): ?><p class="error-msg"><?php echo e($errors['group_name']); ?></p><?php endif; ?>
        </div>
    </div>

    <div class="field<?php echo isset($errors['notes']) ? ' has-error' : ''; ?>">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="5"
                  placeholder="Anything worth remembering about this contact..."><?php echo e($values['notes'] ?? ''); ?></textarea>
        <?php if (isset($errors['notes'])): ?><p class="error-msg"><?php echo e($errors['notes']); ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?php echo e($submitLabel); ?></button>
        <a href="index.php" class="btn btn-link">Cancel</a>
    </div>
</form>
