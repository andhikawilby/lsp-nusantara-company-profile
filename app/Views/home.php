<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <!-- Hero Section -->
    <?= $this->include('sections/hero') ?>

    <!-- Features Highlight Section -->
    <?= $this->include('sections/features') ?>

    <!-- Legalitas Section -->
    <?= $this->include('sections/legalitas') ?>

    <!-- Trusted By Section -->
    <?= $this->include('sections/trusted') ?>

    <!-- Schemes Section -->
    <?= $this->include('sections/schemes') ?>

    <!-- Data Detail Section -->
    <?= $this->include('sections/details') ?>

    <!-- TUK Section -->
    <?= $this->include('sections/tuk') ?>

    <!-- Testimonials Section -->
    <?= $this->include('sections/testimonials') ?>

    

<?= $this->endSection() ?>
