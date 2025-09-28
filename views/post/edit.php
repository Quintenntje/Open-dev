<section class="container container--md">
    <div class="page-header">
        <h1 class="page-title page-title--smaller">Edit Post</h1>
    </div>

    <div class="post-form-container">
        <form action="/post/<?= $post->id ?>/edit" method="POST" class="post-form" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $post->id ?>">
            <div class="form-group">
                <label for="title" class="form-label">Title *</label>
                <input type="text" id="title" name="name" class="input" placeholder="Enter your post title" required
                    value="<?= htmlspecialchars($post->name ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Content *</label>
                <textarea id="content" name="description" class="textarea" rows="12"
                    placeholder="Write your post content here..."
                    required><?= htmlspecialchars($post->description ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category" class="form-label">Category *</label>
                    <select id="category" name="category_id" class="select" required>
                        <option value="">Select a category *</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category->id ?>" <?= (isset($selectedCategory) && $selectedCategory == $category->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category->name) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="featured_image" class="form-label">Featured Image</label>
                <input type="file" id="featured_image" name="featured_image" class="file-input" accept="image/*"
                    value="<?= htmlspecialchars($featuredImage ?? '') ?>">
                <div class="file-input-info">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-upload">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7,10 12,15 17,10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                    <span
                        class="file-input-info__text"><?= htmlspecialchars($post->featured_image ?? 'Click to upload or drag and drop') ?></span>
                    <small>PNG, JPG, GIF up to 10MB</small>
                </div>
            </div>


            <div class="form-actions">
                <a href="/profile" class="button button--md button--ghost">Cancel</a>
                <button type="submit" value="publish" class="button button--md button--primary">Edit
                    Post</button>
            </div>
        </form>
    </div>
</section>