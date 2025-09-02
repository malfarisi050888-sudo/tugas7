<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
    </tr>
    <?php
    $i = 1;
    while ($i < 30) {
        echo "<tr>";
        echo "<td>".$i."</td>";
        echo "<td>Faris ".$i."</td>";
        echo "</tr>";
        $i++;
    }
    ?>
</table>
