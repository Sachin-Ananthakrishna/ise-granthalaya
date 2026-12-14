<?php
    require("../db_config.php");

    function get_author_count(){
        global $connection; 
        $author_count = 0;
        $query = "select count(*) as author_count from authors";
        $query_run = mysqli_query($connection,$query);
        while ($row = mysqli_fetch_assoc($query_run)){
            $author_count = $row['author_count'];
        }
        return($author_count);
    }

    function get_user_count(){
        global $connection; 
        $user_count = 0;
        $query = "select count(*) as user_count from users";
        $query_run = mysqli_query($connection,$query);
        while ($row = mysqli_fetch_assoc($query_run)){
            $user_count = $row['user_count'];
        }
        return($user_count);
    }

    function get_book_count(){
        global $connection; 
        $book_count = 0;
        $query = "select count(*) as book_count from books";
        $query_run = mysqli_query($connection,$query);
        while ($row = mysqli_fetch_assoc($query_run)){
            $book_count = $row['book_count'];
        }
        return($book_count);
    }

    function get_issue_book_count(){
        global $connection; 
        $issue_book_count = 0;
        $query = "select count(*) as issue_book_count from issued_books";
        $query_run = mysqli_query($connection,$query);
        while ($row = mysqli_fetch_assoc($query_run)){
            $issue_book_count = $row['issue_book_count'];
        }
        return($issue_book_count);
    }

    function get_issue_history_count(){
        global $connection; 
        $history_count = 0;
        $query = "select count(*) as history_count from issue_history";
        $query_run = mysqli_query($connection,$query);
        while ($row = mysqli_fetch_assoc($query_run)){
            $history_count = $row['history_count'];
        }
        return($history_count);
    }

?>
