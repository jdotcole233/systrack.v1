<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
})->name('loginn');

Route::get('/loginn','firstTimeController@firmus_login_red');

//Route::post('/first-login','firstTimeController@employee_confirm_password');
Route::get('/first-login','firstTimeController@first_page_show');

Route::post('pass_confirm_update','firstTimeController@employee_confirm_password');


 Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');


//Managers Routes

Route::get('/manager-home/{user?}', 'managerController@managerIndex');

Route::get('/manager-jobs/{user?}', 'managerAdminController@viewJobRequests');
Route::post('/manager-jobs_add/{user?}', 'managerAdminController@addJobRequest')->name('addJobRequest');
Route::post('/manager-jobs_edit/{user?}', 'managerAdminController@editJobRequest')->name('editJobRequest');
Route::post('/manager-jobs_delete/{user?}', 'managerAdminController@deleteJobRequest')->name('deleteJobRequest');
Route::post('/jobs_assign/{user?}', 'managerAdminController@job_make_assignment');
Route::get('/viewJobDetails/{user?}/{id?}', 'managerAdminController@viewJobDetails');
Route::post('/message', 'messagesController@message');
Route::get('/getMessages/{id}', 'messagesController@getMessages');

Route::get('/job_assign_retrieve_information/{id}','managerAdminController@job_assign_retrieve');

Route::get('/manager-my-jobs/{user?}', 'managerController@managerMyJobs');

Route::get('/manager-employees/{user?}', 'managerController@managerEmployees');

Route::get('/manager-report/{user?}', 'managerController@index');
Route::post('/generate_report','managerController@getQueriedResults');




Route::post('/send_client_information/{user?}','managerController@firmus_client_send');
Route::get('/client_edit_get_information/{id}','managerController@firmus_client_edit');
Route::post('/client_edit_information/{id}','managerController@firmus_client_real_edit');
Route::post('/client_delete_information/{id}','managerController@firmus_client_delete');
Route::get('/manager-clients/{user?}', 'managerController@managerClients');



Route::get('new_contact_information_retrieve/{user?}', 'managerController@firmus_new_clients');
Route::get('new_contact_information_retrieve_php/{user?}', 'managerController@firmus_new_clients_php');





//End of Managers Route



//Admin's Routes

Route::get('/admin-home/{user?}', 'systemAdminController@adminIndex');

Route::get('/admin-jobs/{user?}', 'systemAdminController@view_jobs');
Route::post('/admin-edit_jobs', 'systemAdminController@edit_job')->name('editJob');
Route::post('/admin-add_tasks/{user?}', 'systemAdminController@add_task')->name('editTask');
Route::post('/admin-delete_jobs/{user?}', 'systemAdminController@delete_job')->name('deleteJob');
Route::post('/admin-add_jobs/{user?}', 'systemAdminController@add_job')->name('addJob');

Route::get('/admin-employees/{user?}', 'systemAdminController@adminEmployees');


Route::get('/firmus-web-stats/{user?}', 'systemAdminController@adminWebStats');

Route::post('/admin-employees-send-info','systemAdminController@employee_in_system');
Route::get('admin-employees/{user?}','systemAdminController@employee_in_system_retrieve');

Route::get('/employee_in_update_record/{id}','systemAdminController@employee_in_update_record');
Route::post('/employee_in_update_record_user/{id}','systemAdminController@employee_in_update_record_individual');
Route::post('employee_delete_information/{id}','systemAdminController@firmus_employee_delete');
Route::post('/reset_user_password/{user_id}','firstTimeController@reset_user_password');

// End of Admin Routes




//address Routes
Route::post('send_contact','addressController@send_contact_information');
Route::get('/address-book/{user?}','addressController@contact_information_retrieve');
Route::get('/address-book/{id}','addressController@contact_ind_retrieve');
Route::get('/view_firmus_contact/{id}','addressController@contact_retrieve');
Route::post('/update_firmus_contact_info/{id}','addressController@contact_update');
Route::post('/delete_firmus_contact_info/{id}','addressController@contact_delete');
Route::get('/sendReminder','addressController@sendRenewalReminder');
Route::post('/sendEmailRequest','addressController@clientEmailNotification');


// End Address Routes


//meetings Routes
Route::get('/meeting-directory/{user?}','meetingController@meeting_information_display');
Route::post('/make_meetings','meetingController@create_meeting');
Route::get('/get_meeting_information/{id}','meetingController@get_meeting_back');
Route::post('/update_meeting_minutes/{id}','meetingController@update_meeting_minute');
Route::post('/update_meeting_status/{id}','meetingController@update_meeting_status');
Route::post('/send_email_firmus','addressController@sendClientEmail');




Route::post('/add_job', 'systemAdminController@add_job')->name('addJob');
Route::post('/edit_job', 'systemAdminController@edit_job')->name('editJob');
Route::post('/delete_job', 'systemAdminController@delete_job')->name('deleteJob');




//Employee's Routes

Route::get('/employee-home', 'employeeController@employeeIndex');

Route::get('/employee-jobs/{user?}', 'employeeController@employeeJobs');

Route::get('/employee-meetings', 'employeeController@employeeMeetings');
Route::post('/save_job_task_completion','employeeController@save_job_task');
Route::get('/employee-clients/{user?}', 'employeeController@employeeClients');
Route::post('/send_client_information/{user?}','employeeController@firmus_client_send');
Route::get('/client_edit_get_information/{id}','employeeController@firmus_client_edit');
Route::post('/client_edit_information/{id}','employeeController@firmus_client_real_edit');
Route::post('/client_delete_information/{id}','employeeController@firmus_client_delete');







//Finance Officer's Routes

Route::get('/finance-home/{user}', 'financeController@financeIndex');

Route::get('/finance-address-book/{user}', 'financeController@financeAddressBook');

Route::get('/finance-jobs/{user}', 'financeController@viewJobs');
Route::post('/make_payment', 'financeController@makePayment');
Route::get('/viewTransactions/{ref_no?}', 'financeController@viewTransactions');





//Client's Routes

Route::get('/track', 'clientController@track');

Route::post('/tracked-result', 'clientController@trackedResult');

//Notifications
Route::post('/sendNotification', 'notificationController@sendNotification');
Route::get('/getNotification', 'notificationController@getNotification');
Route::post('/deleteNotification', 'notificationController@deleteNotification');
Route::get('/countNotification', 'notificationController@countNotification');
Route::post('/deleteNotificationEmployee/{id}','notificationController@deleteNotificationEmployee');
Route::post('/deleteAllNotification','notificationController@deleteAllNotificationEmployee');




//Profile Page
Route::get('/profile/{user}', 'profileController@index');
Route::post('/profile_update', 'profileController@update');
Route::post('/uploadProfilePic', 'profileController@uploadProfilePic');

//Stats Routes
Route::get('/getManagerStats', 'managerController@getStats');
Route::get('/getEmployeeStats', 'employeeController@getStats');
Route::get('/getAdminStats', 'systemAdminController@getStats');
Route::get('/getFinanceStats', 'financeController@getStats');
