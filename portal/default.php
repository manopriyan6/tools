<?php
// PHP स्क्रिप्ट शुरू होते ही, यह फ़ंक्शन यूज़र को नए URL पर रीडायरेक्ट कर देता है।
// The Location header is used to redirect the user to a new URL.
header("Location: https://app.toolsbysoftpool.in/login");

// 'exit' का उपयोग सुनिश्चित करता है कि रीडायरेक्ट के बाद कोई अन्य कोड प्रोसेस न हो।
// 'exit' ensures that no further code is processed after the redirect.
exit;
?>
