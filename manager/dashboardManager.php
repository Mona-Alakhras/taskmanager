<!DOCTYPE html>
<html lang="en">
<!-- dashboard member -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body id="dashboardSection" class="bg-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
       <div class="flex items-center gap-4">
        <div class="bg-green-500 text-white p-2 rounded-lg">
            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
            </svg>
        </div>
        <div class="flex flex-col  text-lg ">
            <h2 class="font-semibold">Task Manager</h2>
            <span class="text-sm text-gray-500">Member Dashboard</span>
    </div>
       </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-4">
               <div  class="bg-green-100 text-green-600 p-2 rounded-full">
                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                    stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                </svg>
               </div>
               <div class="flex flex-col text-lg ">
                <h2 class="text-gray-600">Team Member</h2>
                <span class="text-sm text-gray-500">Member </span>
               </div>
                
            </div>
            
            <div class="flex items-center gap-2">
                <div>
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM6 11H13V13H6V16L1 12L6 8V11Z">
                        </path>
                    </svg>
                </div>
                <button class="text-black hover:underline"><a href="index.html"> Logout </a></button>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <main class="max-w-5xl mx-auto py-8 px-4">
        <!-- Welcome Banner -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold">Welcome back, Team Member!</h2>
            <p class="text-gray-500 text-sm">Here are your assigned tasks. You can update the status of your tasks as
                you progress.</p>
        </div>

        <!-- Task Summary -->
        <div id="StatusManeger" class="max-w-6xl mx-auto mt-6 mb-6  grid grid-cols-1 md:grid-cols-4 gap-4 px-4">
            <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px"
                        width="20px" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M22 5.18 10.59 16.6l-4.24-4.24 1.41-1.41 2.83 2.83 10-10L22 5.18zm-2.21 5.04c.13.57.21 1.17.21 1.78 0 4.42-3.58 8-8 8s-8-3.58-8-8 3.58-8 8-8c1.58 0 3.04.46 4.28 1.25l1.44-1.44A9.9 9.9 0 0 0 12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10c0-1.19-.22-2.33-.6-3.39l-1.61 1.61z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Tasks</p>
                    <p id="totalTasks" class="text-xl font-bold">0</p>
                </div>
            </div>
        
            <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
                <div class="bg-yellow-100 text-yellow-600 p-2 rounded-lg">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px"
                        width="20px" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12ZM20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12ZM12 12V6C15.3137 6 18 8.68629 18 12H12Z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">In Progress</p>
                    <p id="inProgress" class="text-xl font-bold">0</p>
                </div>
            </div>
        
            <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
                <div class="bg-green-100 text-green-600 p-2 rounded-lg">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px"
                        width="20px" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Completed</p>
                    <p id="completed" class="text-xl font-bold">0</p>
                </div>
            </div>
        
            <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
                <div class="bg-red-100 text-red-600 p-2 rounded-lg">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="20px"
                        width="20px" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"
                            d="M85.57 446.25h340.86a32 32 0 0 0 28.17-47.17L284.18 82.58c-12.09-22.44-44.27-22.44-56.36 0L57.4 399.08a32 32 0 0 0 28.17 47.17z">
                        </path>
                        <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"
                            d="m250.26 195.39 5.74 122 5.73-121.95a5.74 5.74 0 0 0-5.79-6h0a5.74 5.74 0 0 0-5.68 5.95z"></path>
                        <path d="M256 397.25a20 20 0 1 1 20-20 20 20 0 0 1-20 20z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pending</p>
                    <p id="pending" class="text-xl font-bold">0</p>
                </div>
            </div>
        </div>

        <!-- Task List filter js code -->
        <div id="TaskListfilter" class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">My Tasks</h3>
            <!-- display type task -->
            <div id="taskFilter" class="bg-gray-200  rounded-lg button flex  p-3 gap-5 ">  </div>  
            <div>
                <br>
            </div>
            <div class="space-y-4">

               
                 <div id="TaskItem" class="border rounded-lg p-4 ">
                    <!-- Task Item -->
                </div> 
                 </div>
        </div>
    </main>

<script src="js/dashboardMember.js"></script>
</body>

</html>