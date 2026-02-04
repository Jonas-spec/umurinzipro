<?php echo $__env->make('technician.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('technician.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('technician.connect', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Table - Mini View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }

        .container {
            width: 80%;
            margin-left: 240px;
            font-size:12px;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .add-button {
            display: inline-block;
            background-color: #28a745;
            color: #fff;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
            float: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #f8f9fa;
            color: #333;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .action-buttons a {
            margin-right: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .view-btn { color: blue; }
        .edit-btn { color: orange; }
        .delete-btn { color: red; }

        .action-header {
            text-align: center;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Clients Table</h2>

        <div class="clearfix">
            <a href="#" class="add-button" data-bs-toggle="modal" data-bs-target="#addClientModal">+ Add</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th class="action-header">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $counter = 1; ?>
                <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($counter++); ?></td>
                        <td><?php echo e($client->name); ?></td>
                        <td><?php echo e($client->phone); ?></td>
                        <td><?php echo e($client->email); ?></td>
                        <td class="action-buttons">
                            <a class="view-btn" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo e($client->id); ?>">View</a>
                            <a class="edit-btn" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($client->id); ?>">Edit</a>
                            <a class="delete-btn" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo e($client->id); ?>">Delete</a>
                        </td>
                    </tr>

                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal<?php echo e($client->id); ?>" tabindex="-1" aria-labelledby="viewLabel<?php echo e($client->id); ?>" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewLabel<?php echo e($client->id); ?>">View Client</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Name:</strong> <?php echo e($client->name); ?></p>
                                <p><strong>Email:</strong> <?php echo e($client->email); ?></p>
                                <p><strong>Phone:</strong> <?php echo e($client->phone); ?></p>
                                <p><strong>Address:</strong> <?php echo e($client->address); ?></p>
                                <p><strong>City:</strong> <?php echo e($client->city); ?></p>
                                <p><strong>Country:</strong> <?php echo e($client->country); ?></p>
                            </div>
                        </div></div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo e($client->id); ?>" tabindex="-1" aria-labelledby="editLabel<?php echo e($client->id); ?>" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <form method="POST" action="<?php echo e(route('clients.update', $client->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editLabel<?php echo e($client->id); ?>">Edit Client</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label>Name</label>
                                        <input type="text" name="name" value="<?php echo e($client->name); ?>" class="form-control" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?php echo e($client->email); ?>" class="form-control">
                                    </div>
                                    <div class="mb-2">
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="<?php echo e($client->phone); ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div></div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal<?php echo e($client->id); ?>" tabindex="-1" aria-labelledby="deleteLabel<?php echo e($client->id); ?>" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <form method="POST" action="<?php echo e(route('clients.destroy', $client->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteLabel<?php echo e($client->id); ?>">Delete Client</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete <strong><?php echo e($client->name); ?></strong>?
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <!-- Add Client Modal -->
    <div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientLabel" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="<?php echo e(route('clients.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="addClientLabel">Add New Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Client</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div></div>
    </div>

</body>
</html>
<?php echo $__env->make('admin.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH D:\Program\umurinzi\umurinzi\resources\views/technician/register_view_data.blade.php ENDPATH**/ ?>