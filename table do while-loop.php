<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
    </tr>
    <?php
    $i = 1;
    do {
        echo "<tr>";
        echo "<td>".$i."</td>";
        echo "<td>Faris ".$i."</td>";
        echo "</tr>";
        $i++;
    } while ($i < 25);
    ?>
</table>