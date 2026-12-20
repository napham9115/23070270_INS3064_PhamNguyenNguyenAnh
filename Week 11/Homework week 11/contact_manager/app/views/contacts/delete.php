<section class="confirm-panel">
    <h1 class="page-title confirm-title">Delete this contact?</h1>
    <p class="page-subtitle">Are you sure you want to delete this contact? This action cannot be undone.</p>
    <dl class="detail-list">
        <dt>Name</dt><dd><?php echo e($contact['name']); ?></dd>
        <dt>Email</dt><dd><?php echo e($contact['email']); ?></dd>
        <dt>Phone</dt><dd><?php echo $contact['phone'] !== null && $contact['phone'] !== '' ? e($contact['phone']) : '&mdash;'; ?></dd>
        <dt>Group</dt><dd><?php echo e($contact['group_name']); ?></dd>
        <dt>Notes</dt><dd><?php echo $contact['notes'] !== null && $contact['notes'] !== '' ? nl2br(e($contact['notes'])) : '&mdash;'; ?></dd>
        <dt>Created</dt><dd><?php echo e($contact['created_at']); ?></dd>
    </dl>
    <form action="<?php echo e(routeUrl('/delete', ['id' => (int) $id])); ?>" method="post" class="form-actions">
        <input type="hidden" name="id" value="<?php echo (int) $id ?>">
        <button type="submit" class="btn btn-danger">Yes, delete this contact</button>
        <a href="<?php echo e(routeUrl('/')); ?>" class="btn btn-secondary">Cancel, keep it</a>
    </form>
</section>
