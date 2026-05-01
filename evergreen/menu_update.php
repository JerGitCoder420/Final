<h2>Add a New Menu Item</h2>

<form method="POST" action="menu_update.php">

  <label for="item">Item Name:</label>
  <input type="text" id="item" name="item" placeholder="e.g. Caramel Macchiato" required>

  <label for="size">Size:</label>
  <select id="size" name="size" required>
    <option value="" disabled selected>Select…</option>
    <option value="Small">Small</option>
    <option value="Medium">Medium</option>
    <option value="Large">Large</option>
    <option value="One Size">One Size</option>
  </select>

  <label for="price">Price ($):</label>
  <input type="number" id="price" name="price" placeholder="0.00" step="0.01" min="0.01" required>

  <button type="submit">Add Item</button>

</form>

<h2>Current Menu</h2>
<table border="1" cellpadding="6" cellspacing="0">
 <tr><th>ID</th><th>Item</th><th>Size</th><th>Price</th>
 </tr>
<?php
 $conn = new mysqli("localhost", "root", "", "evergreen");
 if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
 $result = $conn->query("SELECT id, item, size, price FROM menu ORDER BY id");
 if ($result && $result->num_rows > 0) {
 while ($row = $result->fetch_assoc()) {
 echo '<tr>'
 . '<td>' . $row["id"] . '</td>'
 . '<td>' . $row["item"] . '</td>'
 . '<td>' . $row["size"] . '</td>'
 . '<td>$' . number_format($row["price"], 2) . '</td>'
 . '</tr>';
 }
 } else {
 echo '<tr><td colspan="4">No items in the menu yet.</td></tr>';
 }
 $conn->close();
?>
</table>