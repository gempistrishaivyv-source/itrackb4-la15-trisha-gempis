# ITRACKB4 – Shoe Collection (LA15: Deciding Who May)

A Laravel shoe collection app. Anyone can browse, search, filter, sort and view shoes. Only signed-in users with the `admin` role can add, edit or delete shoes.

## Part F – README Questions

### F1. The two questions

Last week my app answered "who are you?" (authentication): `RegisterController` and `LoginController` plus the `auth` middleware on the five changing routes in `routes/web.php`. This week it answers "what may you do?" (authorisation), and that answer lives in `app/Policies/ShoePolicy.php`, where `create()`, `update()` and `delete()` check that `$user->role === 'admin'`. The `role` column on the `users` table is what the policy reads.

### F2. Why `role` is not in `$fillable` yet Tinker could set it

`$fillable` only filters mass assignment, meaning calls like `User::create($request->all())` or `$user->update([...])`. In Tinker I wrote `$u->role = 'admin'; $u->save();`, which sets one property directly and does not go through mass assignment, so it works. Keeping `role` out of `$fillable` in `app/Models/User.php` guards me against someone adding a `role=admin` field to my register form and promoting themselves.

### F3. 403 for a non-admin, login page for a guest

A guest typing `/shoe/create` is stopped by the `auth` middleware on my `shoe.create` route, which redirects to the `login` route because the app does not know who they are. A signed-in non-admin passes the middleware, but `Gate::authorize('create', Shoe::class)` in `ShoeController::create()` refuses with a 403 because the app knows who they are and the policy says no. They are deliberately different: sending a guest a 403 would give them no way forward, and sending a signed-in non-admin to the login page would ask them to sign in again when signing in is not the problem.

### F4. Why `index` and `show` are still open to everybody

Browsing the shoe list and opening a shoe's detail page only reads data, so I decided visitors should not need an account for it. That is why `ShoeController::index()` and `show()` have no authorize call, and why `viewAny()` and `view()` in `ShoePolicy` return `true`. If I had forgotten, the policy would say `false` or the routes would be locked; instead the policy, the routes and the controller all agree that these two pages are public.

### F5. Why the role check lives in a policy

My controller (`create`, `store`, `edit`, `update`, `destroy`) and my list page (`shoes/index.blade.php`, through `@can`) both read the same rule from `ShoePolicy`. If I had written `$user->role === 'admin'` by hand in both places, changing the rule later (for example adding an `editor` role) would mean editing several spots, and missing one would leave a button showing that the controller refuses, or a button hidden that the controller still allows. With the policy there is one rule to change.

### F6. What `SESSION_LIFETIME` counts

`SESSION_LIFETIME` counts the minutes of inactivity since my last request to the app, not the total time since I logged in. It does not count how long I have the tab open or how long I have been signed in if I keep clicking. There was no warning because the server only hears from the browser when I make a request; while I sat idle nothing was sent, so the app only discovered the session had expired when I clicked a link and was sent to the login page.
