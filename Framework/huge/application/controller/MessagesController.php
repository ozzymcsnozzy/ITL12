<?php
//PSEUDOCODE
//Check if user logged in -> if no redirect to loginscreen
//Check if unread messages (msg_read = 0)
//when page opens -> Show all users
//  SQL to check how many msg are unread 
//  Where msg_reiver_ID = CurrentUserID AND msg_sender_ID = UserIDInTable
//Display Chat msgs -> Where msg_receiver_ID = CurrentUserID AND msg_sender_ID = chatCLickerUserID AND VIVER VERSA
//onclick of chat -> set all msg_read = 1 where msg_receiver_ID = CurentUserID
//OnSend
//  CurrentUserID = msg_sender_ID; chatClickedUserID = msg_reciever_ID; txtInput = msg;
//  Refresh page


class MessagesController extends Controller
{
    public function index()
    {
        $this->View->render('messages/index', array(
            'messages' => MessagesModel::test()
        ));
    }


}