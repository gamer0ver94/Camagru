<?php
// Create a picture (photo + overlay, merged on the SERVER) and delete a picture.

class ImageController
{
    // Max size of a photo: 5 MB
    const MAX_SIZE = 5 * 1024 * 1024;

    // Max width or height of a photo, in pixels
    const MAX_SIDE = 4000;

    // POST /image/create : webcam photo or uploaded file + chosen overlay
    public function create()
    {
        requireLogin();

        // 1. The overlay must be one of OUR files (never trust the name sent by the browser)
        $overlay = $_POST['overlay'] ?? '';
        // IN_ARRAY(): TRUE IF THE VALUE IS IN THE ARRAY (TRUE = SAME TYPE TOO)
        if (!in_array($overlay, Image::overlays(), true)) {
            $this->fail('Please choose an overlay.');
        }

        // 2. Get the photo bytes: from the webcam if sent, otherwise from the uploaded file
        // EMPTY(): TRUE IF A VARIABLE IS MISSING, '' , 0 OR NULL
        if (!empty($_POST['photo'])) {
            $data = $this->photoFromWebcam();
        } else {
            $data = $this->photoFromUpload();
        }
        // STRLEN(): NUMBER OF BYTES IN A STRING
        if ($data === '' || strlen($data) > self::MAX_SIZE) {
            $this->fail('No photo received, or it is bigger than 5 MB.');
        }

        // 3. Check the REAL type from the file content (the name or extension can lie)
        // FINFO: PHP CLASS THAT DETECTS A FILE TYPE ; BUFFER(): READS IT FROM BYTES IN MEMORY
        $type = (new finfo(FILEINFO_MIME_TYPE))->buffer($data);
        if (!in_array($type, ['image/jpeg', 'image/png'], true)) {
            $this->fail('Only JPEG or PNG images are allowed.');
        }

        // 4. Refuse giant images (a small file can unpack into a huge image and use all the memory)
        // GETIMAGESIZEFROMSTRING(): READS THE WIDTH [0] AND HEIGHT [1] WITHOUT OPENING THE WHOLE IMAGE
        $size = getimagesizefromstring($data);
        if ($size === false || $size[0] > self::MAX_SIDE || $size[1] > self::MAX_SIDE) {
            $this->fail('The image must be at most ' . self::MAX_SIDE . ' x ' . self::MAX_SIDE . ' pixels.');
        }

        // 5. Open the photo with GD
        // IMAGECREATEFROMSTRING(): GD, BUILDS AN IMAGE FROM BYTES (FALSE IF BROKEN)
        $photo = imagecreatefromstring($data);
        if ($photo === false) {
            $this->fail('This image is broken.');
        }

        // 6. Merge photo + overlay, save it as a NEW JPEG file (hidden code in the upload is lost)
        $result = $this->merge($photo, $overlay);
        // BIN2HEX(RANDOM_BYTES(16)): 32 RANDOM HEX CHARACTERS (UNGUESSABLE FILE NAME)
        $filename = bin2hex(random_bytes(16)) . '.jpg';
        // IMAGEJPEG(): GD, SAVES THE IMAGE AS A JPEG FILE (90 = QUALITY)
        imagejpeg($result, PUBLIC_DIR . '/uploads/' . $filename, 90);

        // 7. Remember it in the database
        Image::create(Session::userId(), $filename);

        Session::flash('success', 'Picture saved!');
        redirect('/editor');
    }

    // POST /image/delete : delete one of MY pictures
    public function delete()
    {
        requireLogin();

        // (INT): TURNS THE VALUE INTO A WHOLE NUMBER
        $image = Image::findById((int) ($_POST['id'] ?? 0));

        // Only the author can delete it (checked on the server, not just by hiding the button)
        if (!$image || $image['user_id'] != Session::userId()) {
            $this->fail('You can only delete your own pictures.');
        }

        // Delete the file, then the database row
        $file = PUBLIC_DIR . '/uploads/' . $image['filename'];
        // FILE_EXISTS(): TRUE IF THE FILE IS THERE ; UNLINK(): DELETES A FILE
        if (file_exists($file)) {
            unlink($file);
        }
        Image::delete($image['id']);

        Session::flash('success', 'Picture deleted.');
        redirect('/editor');
    }

    // ===== Helpers =====

    // Webcam: the browser sends text like "data:image/jpeg;base64,/9j/4AAQ..."
    private function photoFromWebcam()
    {
        $text = $_POST['photo'];

        // Keep only the part after the comma (the image itself, in base64)
        // STRPOS(): POSITION OF A TEXT INSIDE ANOTHER TEXT (FALSE IF NOT FOUND)
        $comma = strpos($text, ',');
        if ($comma === false) {
            return '';
        }

        // SUBSTR(): CUTS A PART OF A STRING
        // BASE64_DECODE(): TURNS BASE64 TEXT BACK INTO BYTES (TRUE = REFUSE INVALID CHARACTERS)
        $data = base64_decode(substr($text, $comma + 1), true);

        // Return '' when decoding failed (base64_decode returns false)
        return $data === false ? '' : $data;
    }

    // Upload: the file sent with <input type="file" name="upload">
    private function photoFromUpload()
    {
        // $_FILES: PHP FILLS IT WITH THE UPLOADED FILES (NAME, TMP_NAME, SIZE, ERROR...)
        $file = $_FILES['upload'] ?? null;

        // No file, or the upload failed (UPLOAD_ERR_OK = PHP CONSTANT FOR "NO ERROR")
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        // FILE_GET_CONTENTS(): READS A WHOLE FILE INTO A STRING
        return file_get_contents($file['tmp_name']);
    }

    // Build the final 640x480 picture: photo (cropped to 4:3) with the overlay on top
    private function merge($photo, $overlayName)
    {
        // IMAGECREATETRUECOLOR(): GD, NEW EMPTY IMAGE OF THIS WIDTH AND HEIGHT
        $result = imagecreatetruecolor(Image::WIDTH, Image::HEIGHT);

        // Crop the photo to 4:3 from its center, so it is never stretched
        // IMAGESX() / IMAGESY(): GD, WIDTH / HEIGHT OF AN IMAGE
        $width  = imagesx($photo);
        $height = imagesy($photo);
        // MIN(): THE SMALLEST OF THE VALUES
        $cropWidth  = (int) min($width, $height * 4 / 3);  // widest 4:3 box that fits
        $cropHeight = (int) ($cropWidth * 3 / 4);
        $cropX = (int) (($width - $cropWidth) / 2);          // centered
        $cropY = (int) (($height - $cropHeight) / 2);

        // IMAGECOPYRESAMPLED(): GD, COPIES PART OF AN IMAGE INTO ANOTHER AND RESIZES IT
        // ARGUMENTS: DESTINATION, SOURCE, DEST X, DEST Y, SOURCE X, SOURCE Y, DEST WIDTH, DEST HEIGHT, SOURCE WIDTH, SOURCE HEIGHT
        imagecopyresampled($result, $photo, 0, 0, $cropX, $cropY,
            Image::WIDTH, Image::HEIGHT, $cropWidth, $cropHeight);

        // Put the overlay on top: its transparent parts let the photo show through
        // IMAGECREATEFROMPNG(): GD, OPENS A PNG FILE (KEEPS ITS TRANSPARENCY)
        $overlay = imagecreatefrompng(PUBLIC_DIR . '/overlays/' . $overlayName);
        imagecopyresampled($result, $overlay, 0, 0, 0, 0,
            Image::WIDTH, Image::HEIGHT, imagesx($overlay), imagesy($overlay));

        return $result;
    }

    // Show an error message and go back to the editor
    private function fail($message)
    {
        Session::flash('error', $message);
        redirect('/editor');
    }
}
