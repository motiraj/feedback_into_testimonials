<?php
function display_data(){
    echo '<div class="wrap" id="wrap"><h1>Feedback Data</h1>';
    $comments = get_comments([
        'post_id' => get_the_ID(),
        'status' => 'approve',
        'type' => 'feedback', // Optional if you set a comment_type
    ]);
    echo'<table> <th>Name</th> <th>Feedback</th> <th> Rating</th>' ;
    foreach ($comments as $comment) {
      
        $rating = get_comment_meta($comment->comment_ID, 'rating', true);
    
        echo "<tr><td><strong>{$comment->comment_author}</strong></td> <td> {$comment->comment_content}</td><td>";
        if(($rating)==1){
           echo '<span class="rating_star">★</span>';
        }
        else if(($rating== 2)) {
            echo ' <span class="rating_star">★★</span>';
        }
        else if(($rating== 3)) {
            echo ' <span class="rating_star">★★★</span>';
        }
        else if(($rating== 4)) {
            echo ' <span class="rating_star">★★★★</span>';
        }
        else if(($rating== 5)) {
            echo ' <span class="rating_star">★★★★★</span></td></tr>';
        }
       // echo "<td>Rating: {$rating}</td></tr>";
    }

    echo'</table>';
}

// short code function for Input submit form
function my_tools_shortcode() {
    ob_start();
echo '<div class="feedback_form" id="feedback_form">';
echo '<form method="POST" actions="">';
echo  '<div class="form_control">'.
        '<label for="username"> Enter Your Name</label><br>'.
        '<input type="textbox" name="user_name"class="user_name" id="user_name" placeholder="Enter Your Name" required /><br>'.
        '<label for="user_email"> Enter Your Email:<br></label>'.
        '<input type="email" id="user_email" name="user_email" class="user_email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" size="30" placeholder="Enter your email ID" required  /><br>'.
        '<label for="story"> Enter Your Feedback:<br></label>'.
        '<textarea id="story" class="story" name="story" >Plaese input your feedback</textarea>'.
'<div class="rating">
<input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
<input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
<input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
<input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
<input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
</div>'.
'<p>Rate Your Experiances </p>'.
'<input type="submit" Name="submitt" value="SUBMIT" class="submitt" id="submitt">'.
'<input type="reset" Name="reset" value="RESET" class="reset"id="reset">'.
    '</div>'.
'</form>'.
'</div>';
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username=trim($_POST['user_name']);
    $useremail=trim($_POST['user_email']);
    $userfeedback=trim($_POST['story']);
    $userrating=$_POST['rating'];
   
    if(isset($_POST['submitt']))
    {
        $comment_data = array(
            'comment_post_ID'      => 0, // Use 0 if you are not associating this with a specific post
            'comment_author'       => $username,
            'comment_author_url'   => '',
            'comment_author_email' => $useremail,
            'comment_content'      => $userfeedback,
            'comment_type'         => 'feedback', // Custom comment type
            'comment_parent'       => 0,
            'user_id'              => get_current_user_id(),
            'comment_date'         => current_time('mysql'),
            'comment_author_IP'    => $_SERVER['REMOTE_ADDR'],
            'comment_agent'        => $_SERVER['HTTP_USER_AGENT'],
        );
        $comment_id = wp_insert_comment($comment_data);

    if ($comment_id && $userrating) {
        add_comment_meta($comment_id, 'rating', $userrating);
    }
    echo '<div style="color: green;">Thank you for your feedback!</div>';
    }
}
return ob_get_clean();
}
// register for short code
add_shortcode('my_tools_code', 'my_tools_shortcode');


?>
