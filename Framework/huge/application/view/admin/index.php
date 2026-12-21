<div class="container">
    <h1>Admin/index</h1>

    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <h3>What happens here ?</h3>

        <div>
            This controller/action/view shows a list of all users in the system. with the ability to soft delete a user
            or suspend a user.
        </div>
        <div>
            <table id="usersTable" class="display overview-table">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>User's email</th>
                    <th>Activated ?</th>
                    <th>Link to user's profile</th>
                    <th>Suspension time in days</th>
                    <th>Soft delete</th>
                    <th>Submit</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <?php $formId = 'account-settings-' . (int) $user->user_id; ?>
                    <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                        <td><?= $user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>" alt="" />
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= $user->user_email; ?></td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                        <td>
                            <a href="<?= Config::get('URL') . 'profile/showProfile/' . $user->user_id; ?>">Profile</a>
                        </td>
                        <td>
                            <input type="number" name="suspension" form="<?= $formId; ?>" min="0" />
                        </td>
                        <td>
                            <input type="checkbox" name="softDelete" form="<?= $formId; ?>" <?php if ($user->user_deleted) { ?>checked<?php } ?> />
                        </td>
                        <td>
                            <form id="<?= $formId; ?>" action="<?= Config::get('URL'); ?>admin/actionAccountSettings" method="post">
                                <input type="hidden" name="user_id" value="<?= $user->user_id; ?>" />
                                <input type="submit" value="Save" />
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    new DataTable('#usersTable', {
        pageLength: 10,

        order: [[0, 'asc']],

        columnDefs: [
            { orderable: false, targets: [1, 5, 6, 7, 8] }
        ]
    });
</script>