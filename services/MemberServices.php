<?php
function getAllMembers($conn)
{
    $sql = "SELECT * FROM members";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_all(MYSQLI_ASSOC);
}

function getMemberById($conn, $id)
{
    $sql = "SELECT * FROM members WHERE member_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}
?>