# TODO: Fix Soft Deleted Reviews Visible on Shop Page

- [x] Step 1: Edit ItemController.php getItems() - add whereNull('reviews.deleted_at') to reviews query
- [ ] Step 2: Test shop page /shop - trashed reviews hidden
- [ ] Step 3: Test item detail /items/{id} - still correct
- [ ] Step 4: Clear cache `php artisan cache:clear`
- [ ] Step 5: Complete
