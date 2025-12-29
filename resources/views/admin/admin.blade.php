<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Admin Panel</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#1e3a8a',
                        accent: '#3b82f6',
                        danger: '#dc2626',
                        success: '#16a34a'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100">
    <!-- Admin Dashboard Layout -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-primary mb-1">University</h1>
                <p class="text-gray-500 text-sm">Admin Dashboard</p>
            </div>
            <nav class="mt-6">
                <a href="#" class="block py-3 px-6 text-primary bg-blue-50 border-r-4 border-primary">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="#blog-section" class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-primary">
                    <i class="fas fa-blog mr-3"></i> Blog Posts
                </a>
                <a href="#courses-section" class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-primary">
                    <i class="fas fa-book mr-3"></i> Courses
                </a>
                <a href="#teachers-section" class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-primary">
                    <i class="fas fa-chalkboard-teacher mr-3"></i> Teachers
                </a>
                <a href="#users-section" class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-primary">
                    <i class="fas fa-users mr-3"></i> Users
                </a>
                <div class="mt-10 px-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold">
                            A
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">Admin User</p>
                            <p class="text-sm text-gray-500">Super Admin</p>
                        </div>
                    </div>
                    <button class="mt-6 w-full py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm p-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">Admin Dashboard</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Last login: Today, 10:30 AM</span>
                        <div class="relative">
                            <button class="p-2 bg-gray-100 rounded-full">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Stats -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-blog text-primary text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">24</h3>
                            <p class="text-gray-500">Blog Posts</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-book text-success text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">18</h3>
                            <p class="text-gray-500">Courses</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">42</h3>
                            <p class="text-gray-500">Teachers</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-users text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">1,245</h3>
                            <p class="text-gray-500">Students</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Admin Content -->
            <div class="p-6">
                <!-- Blog Management Section -->
                <section id="blog-section" class="mb-10">
                    <div class="bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Blog Posts Management</h3>
                            <button id="add-blog-btn" class="bg-primary hover:bg-secondary text-white py-2 px-4 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i> Add New Blog Post
                            </button>
                        </div>

                        <!-- Blog Posts Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">New Research in Computer Science</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Dr. Sarah Johnson</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Research</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2023-10-15</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3 edit-blog-btn">Edit</button>
                                            <button class="text-red-600 hover:text-red-900 delete-blog-btn">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Upcoming University Events</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Admin Office</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Events</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2023-10-12</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3 edit-blog-btn">Edit</button>
                                            <button class="text-red-600 hover:text-red-900 delete-blog-btn">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Courses Management Section -->
                <section id="courses-section" class="mb-10">
                    <div class="bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Courses Management</h3>
                            <button id="add-course-btn" class="bg-primary hover:bg-secondary text-white py-2 px-4 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i> Add New Course
                            </button>
                        </div>

                        <!-- Courses Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credits</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Students</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">CS-501</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Advanced Algorithms</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Computer Science</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">45</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3 edit-course-btn">Edit</button>
                                            <button class="text-red-600 hover:text-red-900 delete-course-btn">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">MATH-301</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Linear Algebra</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Mathematics</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">4</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">38</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3 edit-course-btn">Edit</button>
                                            <button class="text-red-600 hover:text-red-900 delete-course-btn">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Teachers Management Section -->
                <section id="teachers-section" class="mb-10">
                    <div class="bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Teachers Management</h3>
                            <button id="add-teacher-btn" class="bg-primary hover:bg-secondary text-white py-2 px-4 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i> Add Teacher Card
                            </button>
                        </div>

                        <!-- Teachers Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Teacher Card 1 -->
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold">
                                        SJ
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-lg">Dr. Sarah Johnson</h4>
                                        <p class="text-gray-600 text-sm">Professor, Computer Science</p>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <p class="text-gray-700"><i class="fas fa-envelope mr-2 text-primary"></i> sarah.johnson@university.edu</p>
                                    <p class="text-gray-700 mt-2"><i class="fas fa-phone mr-2 text-primary"></i> +1 (555) 123-4567</p>
                                </div>
                                <div class="flex justify-between">
                                    <button class="text-blue-600 hover:text-blue-900 edit-teacher-btn">Edit</button>
                                    <button class="text-red-600 hover:text-red-900 delete-teacher-btn">Delete</button>
                                </div>
                            </div>

                            <!-- Teacher Card 2 -->
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 rounded-full bg-green-600 flex items-center justify-center text-white text-xl font-bold">
                                        MR
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-lg">Dr. Michael Roberts</h4>
                                        <p class="text-gray-600 text-sm">Associate Professor, Mathematics</p>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <p class="text-gray-700"><i class="fas fa-envelope mr-2 text-primary"></i> michael.roberts@university.edu</p>
                                    <p class="text-gray-700 mt-2"><i class="fas fa-phone mr-2 text-primary"></i> +1 (555) 987-6543</p>
                                </div>
                                <div class="flex justify-between">
                                    <button class="text-blue-600 hover:text-blue-900 edit-teacher-btn">Edit</button>
                                    <button class="text-red-600 hover:text-red-900 delete-teacher-btn">Delete</button>
                                </div>
                            </div>

                            <!-- Add New Teacher Card Placeholder -->
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center hover:bg-gray-50 cursor-pointer" id="add-teacher-card">
                                <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 text-2xl mb-4">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <p class="text-gray-500 font-medium">Add New Teacher</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Users Management Section -->
                <section id="users-section" class="mb-10">
                    <div class="bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Users Management</h3>
                            <button class="bg-primary hover:bg-secondary text-white py-2 px-4 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i> Add New User
                            </button>
                        </div>

                        <!-- Users Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-sm font-bold mr-3">
                                                    AJ
                                                </div>
                                                <div class="text-sm font-medium text-gray-900">Alex Johnson</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">alex.johnson@university.edu</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Admin</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2023-01-15</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                            <button class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Forms -->
    <div id="modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 id="modal-title" class="text-2xl font-bold text-gray-800">Add New Blog Post</h3>
                    <button id="close-modal" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <!-- Dynamic Form Content will be inserted here -->
                <div id="modal-content">
                    <!-- Form content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Confirm Deletion</h3>
                </div>
                <p id="confirm-message" class="text-gray-700 mb-8">Are you sure you want to delete this item? This action cannot be undone.</p>
                <div class="flex justify-end space-x-4">
                    <button id="cancel-delete" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button id="confirm-delete" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample data for forms
        const forms = {
            blog: `
        <form id="blog-form" action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Blog Title</label>
                    <input type="text" name="title" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Enter blog title" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category" class="w-full p-3 border border-gray-300 rounded-lg" required>
                        <option value="">Select Category</option>
                        <option value="research">Research</option>
                        <option value="events">Events</option>
                        <option value="announcements">Announcements</option>
                        <option value="academics">Academics</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                    <textarea name="content" class="w-full p-3 border border-gray-300 rounded-lg" rows="6" placeholder="Write your blog content here..." required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500">Drag & drop or click to upload</p>
                        <input type="file" name="featured_image" class="hidden">
                    </div>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancel-form" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-primary hover:bg-secondary text-white rounded-lg">Save Blog Post</button>
                </div>
            </div>
        </form>
    `,
            course: `
        <form id="course-form" action="{{ route('admin.course.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                        <input type="text" name="code" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="e.g. CS-501" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                        <input type="text" name="name" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="e.g. Advanced Algorithms" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                    <select name="department" class="w-full p-3 border border-gray-300 rounded-lg" required>
                        <option value="">Select Department</option>
                        <option value="computer-science">Computer Science</option>
                        <option value="mathematics">Mathematics</option>
                        <option value="physics">Physics</option>
                        <option value="chemistry">Chemistry</option>
                        <option value="business">Business Administration</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Credits</label>
                        <input type="number" name="credits" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="e.g. 3" min="1" max="6" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Students</label>
                        <input type="number" name="max_students" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="e.g. 50" min="1" max="200" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                    <textarea name="description" class="w-full p-3 border border-gray-300 rounded-lg" rows="4" placeholder="Describe the course..." required></textarea>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancel-form" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-primary hover:bg-secondary text-white rounded-lg">Save Course</button>
                </div>
            </div>
        </form>
    `,
            teacher: `
        <form id="teacher-form" action="{{ route('admin.teacher.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                        <input type="text" name="first_name" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Enter first name" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                        <input type="text" name="last_name" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Enter last name" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="teacher@university.edu" required>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="+1 (555) 123-4567" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select name="department" class="w-full p-3 border border-gray-300 rounded-lg" required>
                            <option value="">Select Department</option>
                            <option value="computer-science">Computer Science</option>
                            <option value="mathematics">Mathematics</option>
                            <option value="physics">Physics</option>
                            <option value="chemistry">Chemistry</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Position</label>
                    <input type="text" name="position" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="e.g. Professor, Associate Professor" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Biography</label>
                    <textarea name="biography" class="w-full p-3 border border-gray-300 rounded-lg" rows="4" placeholder="Brief biography of the teacher..." required></textarea>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancel-form" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-primary hover:bg-secondary text-white rounded-lg">Save Teacher</button>
                </div>
            </div>
        </form>
    `
        };


        // Modal functionality
        const modal = document.getElementById('modal');
        const modalTitle = document.getElementById('modal-title');
        const modalContent = document.getElementById('modal-content');
        const closeModal = document.getElementById('close-modal');
        const cancelForm = document.getElementById('cancel-form');

        // Buttons to open modals
        const addBlogBtn = document.getElementById('add-blog-btn');
        const addCourseBtn = document.getElementById('add-course-btn');
        const addTeacherBtn = document.getElementById('add-teacher-btn');
        const addTeacherCard = document.getElementById('add-teacher-card');

        // Edit buttons
        const editBlogBtns = document.querySelectorAll('.edit-blog-btn');
        const editCourseBtns = document.querySelectorAll('.edit-course-btn');
        const editTeacherBtns = document.querySelectorAll('.edit-teacher-btn');

        // Delete buttons
        const deleteBlogBtns = document.querySelectorAll('.delete-blog-btn');
        const deleteCourseBtns = document.querySelectorAll('.delete-course-btn');
        const deleteTeacherBtns = document.querySelectorAll('.delete-teacher-btn');

        // Confirmation modal
        const confirmModal = document.getElementById('confirm-modal');
        const confirmMessage = document.getElementById('confirm-message');
        const cancelDelete = document.getElementById('cancel-delete');
        const confirmDelete = document.getElementById('confirm-delete');

        // Open modal for adding blog
        addBlogBtn.addEventListener('click', () => {
            modalTitle.textContent = 'Add New Blog Post';
            modalContent.innerHTML = forms.blog;
            modal.classList.remove('hidden');
            attachFormSubmitHandler('blog-form');
        });

        // Open modal for adding course
        addCourseBtn.addEventListener('click', () => {
            modalTitle.textContent = 'Add New Course';
            modalContent.innerHTML = forms.course;
            modal.classList.remove('hidden');
            attachFormSubmitHandler('course-form');
        });

        // Open modal for adding teacher (both buttons)
        addTeacherBtn.addEventListener('click', openTeacherModal);
        addTeacherCard.addEventListener('click', openTeacherModal);

        function openTeacherModal() {
            modalTitle.textContent = 'Add New Teacher';
            modalContent.innerHTML = forms.teacher;
            modal.classList.remove('hidden');
            attachFormSubmitHandler('teacher-form');
        }

        // Edit blog button handlers
        editBlogBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                modalTitle.textContent = 'Edit Blog Post';
                modalContent.innerHTML = forms.blog;
                modal.classList.remove('hidden');
                attachFormSubmitHandler('blog-form');
            });
        });

        // Edit course button handlers
        editCourseBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                modalTitle.textContent = 'Edit Course';
                modalContent.innerHTML = forms.course;
                modal.classList.remove('hidden');
                attachFormSubmitHandler('course-form');
            });
        });

        // Edit teacher button handlers
        editTeacherBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                modalTitle.textContent = 'Edit Teacher';
                modalContent.innerHTML = forms.teacher;
                modal.classList.remove('hidden');
                attachFormSubmitHandler('teacher-form');
            });
        });

        // Delete button handlers
        deleteBlogBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                confirmMessage.textContent = 'Are you sure you want to delete this blog post? This action cannot be undone.';
                confirmModal.classList.remove('hidden');
            });
        });

        deleteCourseBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                confirmMessage.textContent = 'Are you sure you want to delete this course? This action cannot be undone.';
                confirmModal.classList.remove('hidden');
            });
        });

        deleteTeacherBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                confirmMessage.textContent = 'Are you sure you want to delete this teacher card? This action cannot be undone.';
                confirmModal.classList.remove('hidden');
            });
        });

        // Close modal
        closeModal.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        // Close modal when clicking cancel in forms
        document.addEventListener('click', (e) => {
            if (e.target && e.target.id === 'cancel-form') {
                modal.classList.add('hidden');
            }
        });

        // Close confirmation modal
        cancelDelete.addEventListener('click', () => {
            confirmModal.classList.add('hidden');
        });

        // Confirm deletion
        confirmDelete.addEventListener('click', () => {
            // In a real app, you would send a delete request to the server here
            alert('Item deleted successfully!');
            confirmModal.classList.add('hidden');
        });

        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
            if (e.target === confirmModal) {
                confirmModal.classList.add('hidden');
            }
        });

        // Form submission handler
        function attachFormSubmitHandler(formId) {
            // This would be attached after the form is loaded into the DOM
            setTimeout(() => {
                const form = document.getElementById(formId);
                if (form) {
                    form.addEventListener('submit', (e) => {
                        e.preventDefault();
                        // In a real Laravel app, you would submit the form data to the server here
                        alert('Form submitted successfully!');
                        modal.classList.add('hidden');
                    });
                }
            }, 100);
        }

        // Smooth scrolling for sidebar links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 20,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Demo notification
        setTimeout(() => {
            const notificationBtn = document.querySelector('.fa-bell').parentElement;
            notificationBtn.classList.add('animate-pulse');
        }, 2000);
    </script>
</body>

</html>