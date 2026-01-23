<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@400;600&display=swap');

    body {
        background-color: #050505;
        background-image: 
            linear-gradient(rgba(188, 19, 254, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(188, 19, 254, 0.05) 1px, transparent 1px);
        background-size: 30px 30px;
        color: #fff;
        font-family: 'Inter', sans-serif;
        margin: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    form {
        width: 100%;
        max-width: 500px;
        display: flex;
        flex-direction: column;
        padding: 35px;
        margin-top: 50px;
        background-color: #0f0f0f;
        border: 2px solid #00E5FF; 
        box-shadow: 0 0 20px rgba(0, 229, 255, 0.2), inset 0 0 10px rgba(188, 19, 254, 0.1);
        border-radius: 0px;
        clip-path: polygon(0 0, 95% 0, 100% 5%, 100% 100%, 5% 100%, 0 95%);
        gap: 20px;
    }

    form div {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    label {
        font-family: 'Orbitron', sans-serif;
        font-size: 0.8rem;
        color: #BC13FE; 
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    input, textarea {
        padding: 12px;
        border-radius: 4px;
        border: 1px solid #BC13FE;
        background-color: #1a1a1a;
        color: #00E5FF; 
        font-family: 'Inter', sans-serif;
        outline: none;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
        border-color: #00E5FF;
        box-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
    }

    button {
        margin-top: 10px;
        padding: 12px;
        border-radius: 0;
        border: none;
        font-family: 'Orbitron', sans-serif;
        font-weight: 600;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
        clip-path: polygon(10% 0, 100% 0, 90% 100%, 0 100%);
    }

    button[name="add_post"] {
        background: linear-gradient(90deg, #BC13FE, #00E5FF);
        color: #fff;
        box-shadow: 0 0 15px rgba(188, 19, 254, 0.4);
    }

    button[name="add_post"]:hover {
        box-shadow: 0 0 25px rgba(0, 229, 255, 0.6);
        transform: translateY(-2px);
    }

    button[name="display_posts"] {
        background: transparent;
        border: 1px solid #00E5FF;
        color: #00E5FF;
    }

    button[name="display_posts"]:hover {
        background: rgba(0, 229, 255, 0.1);
        color: #fff;
    }

    table {
        width: 100%;
        max-width: 800px;
        border-collapse: collapse;
        margin: 40px 0;
        background: #0f0f0f;
        border: 1px solid #BC13FE; 
        box-shadow: 0 0 15px rgba(188, 19, 254, 0.2);
    }

    th {
        background: #1a1a1a;
        color: #00E5FF;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #BC13FE;
        text-transform: uppercase;
        font-family: 'Orbitron', sans-serif;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }

    td {
        padding: 12px 15px;
        border-bottom: 1px solid #222;
        color: #eee;
        font-size: 0.9rem;
    }

    tr:hover {
        background: rgba(188, 19, 254, 0.05);
    }

    .neon-blue {
        color: #00E5FF !important; 
        text-shadow: 0 0 5px rgba(0, 229, 255, 0.5);
    }

    .neon-purple {
        color: #BC13FE !important;
        text-shadow: 0 0 5px rgba(188, 19, 254, 0.5);
    }

    .error-msg {
        color: #00E5FF;
        font-family: 'Orbitron', sans-serif;
        text-align: center;
        margin-top: 20px;
    }
</style>

<form method="POST">
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>
    </div>

    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
    </div>

    <div>
        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" required></textarea>
    </div>

    <div>
        <button type="submit" name="add_post">Send</button>
        <button name="display_posts" formnovalidate>Show Reviews</button>
    </div>
</form>



<?php 
if (isset($_POST['add_post'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    $date = date('d/m/y H:i:s');

    $clean_comment = str_replace("\n", "<br>", $comment);
    $line = "<<$name|$email|$date|$clean_comment>>" . PHP_EOL;
    file_put_contents('guestbook.txt', $line, FILE_APPEND);
    echo "<p style='color: #00E5FF; text-align: center;'>Your comment saved successfully!</p>";
}

if (isset($_POST['display_posts'])) {
    if (file_exists('guestbook.txt') && filesize('guestbook.txt') > 0) {
        $all_reviews = file('guestbook.txt');
        $all_reviews = array_reverse($all_reviews);
        $last_five = array_slice($all_reviews, 0, 5); 

        echo "<table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($last_five as $line) {
            $clean_line = trim($line, "<>\n\r "); 
            $data = explode('|', $clean_line);

            if (count($data) == 4) {
                echo "<tr>
                        <td class='neon-blue'>$data[0]</td>
                        <td class='neon-purple'>$data[1]</td>
                        <td>$data[2]</td>
                        <td class='comment-text'>$data[3]</td>
                    </tr>";
            }
        }
        echo "</tbody></table>"; 
    } else {
        echo "<p style='color: red; text-align:center;'>No reviews yet!</p>";
    }
}
?>