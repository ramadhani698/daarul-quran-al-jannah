import { test, expect } from '@playwright/test';
import { loginAsAdmin } from '../helpers/login';

test('admin can log in and reach dashboard', async ({ page }) => {
    await loginAsAdmin(page);

    await expect(page).toHaveURL(/dashboard/);
    // aside = admin sidebar, confirms admin layout rendered
    await expect(page.locator('aside').first()).toBeVisible();
});
