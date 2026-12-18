<?php

class ImageController
{
    const MAX_SIZE = 5 * 1024 * 1024;

    const MAX_SIDE = 4000;

    public function create()
    {
        requireLogin();

        $overlay = input($_POST, 'overlay');
        if (!in_array($overlay, Image::overlays(), true)) {
            $this->fail('Please choose an overlay.');
        }

        if (input($_POST, 'photo') !== '') {
            $data = $this->photoFromWebcam();
        } else {
            $data = $this->photoFromUpload();
        }
        if ($data === '' || strlen($data) > self::MAX_SIZE) {
            $this->fail('No photo received, or it is bigger than 5 MB.');
        }

        $info = @getimagesizefromstring($data);
        if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png'], true)) {
            $this->fail('Only JPEG or PNG images are allowed.');
        }

        if ($info[0] > self::MAX_SIDE || $info[1] > self::MAX_SIDE) {
            $this->fail('The image must be at most ' . self::MAX_SIDE . ' x ' . self::MAX_SIDE . ' pixels.');
        }

        $photo = @imagecreatefromstring($data);
        if ($photo === false) {
            $this->fail('This image is broken.');
        }

        $result = $this->merge($photo, $overlay);
        $filename = bin2hex(random_bytes(16)) . '.jpg';
        $path = PUBLIC_DIR . '/uploads/' . $filename;
        if (!@imagejpeg($result, $path, 90) || !is_file($path) || filesize($path) === 0) {
            if (is_file($path)) {
                unlink($path);
            }
            $this->fail('The picture could not be saved.');
        }

        try {
            Image::create(Session::userId(), $filename);
        } catch (Throwable $error) {
            unlink($path);
            throw $error;
        }

        Session::flash('success', 'Picture saved!');
        redirect('/editor');
    }

    public function delete()
    {
        requireLogin();

        $image = Image::findById((int) input($_POST, 'id'));

        if (!$image || $image['user_id'] != Session::userId()) {
            $this->fail('You can only delete your own pictures.');
        }

        $file = PUBLIC_DIR . '/uploads/' . $image['filename'];
        if (is_file($file) && !@unlink($file)) {
            $this->fail('The picture could not be deleted.');
        }
        Image::delete($image['id']);

        Session::flash('success', 'Picture deleted.');
        redirect('/editor');
    }

    private function photoFromWebcam()
    {
        $text = input($_POST, 'photo');

        $parts = explode(',', $text);
        if (!isset($parts[1])) {
            return '';
        }

        $data = base64_decode($parts[1], true);

        return $data === false ? '' : $data;
    }

    private function photoFromUpload()
    {
        $file = $_FILES['upload'] ?? null;

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        return file_get_contents($file['tmp_name']);
    }

    private function merge(GdImage $photo, string $overlayName)
    {
        $result = imagecreatetruecolor(Image::WIDTH, Image::HEIGHT);

        $width  = imagesx($photo);
        $height = imagesy($photo);

        $cropWidth = min($width, max(1, (int) round($height * 4 / 3)));
        $cropHeight = min($height, max(1, (int) round($cropWidth * 3 / 4)));
        $cropX = (int) (($width - $cropWidth) / 2);
        $cropY = (int) (($height - $cropHeight) / 2);

        imagecopyresampled($result, $photo, 0, 0, $cropX, $cropY,
            Image::WIDTH, Image::HEIGHT, $cropWidth, $cropHeight);

        $overlay = imagecreatefrompng(PUBLIC_DIR . '/overlays/' . $overlayName);
        imagecopyresampled($result, $overlay, 0, 0, 0, 0,
            Image::WIDTH, Image::HEIGHT, imagesx($overlay), imagesy($overlay));

        return $result;
    }

    private function fail(string $message)
    {
        Session::flash('error', $message);
        redirect('/editor');
    }
}
