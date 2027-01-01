<dialog id="deleteModal" class="confirm-dialog" aria-labelledby="deleteModalTitle" aria-describedby="deleteModalDesc">
    <div class="confirm-dialog-body">
        <div class="confirm-dialog-icon" aria-hidden="true">&#128465;</div>
        <h2 id="deleteModalTitle">Delete blog post?</h2>
        <p id="deleteModalDesc">
            Are you sure you want to permanently delete
            <strong id="deletePostTitle">this post</strong>? This action cannot be undone.
        </p>
        <div class="confirm-dialog-actions">
            <button type="button" class="btn btn-secondary" id="cancelDeleteBtn">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete Post</button>
        </div>
    </div>
</dialog>
