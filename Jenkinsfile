// Jenkinsfile
pipeline {
    agent any

    stages {
        stage('Source Checkout') {
            steps {
                echo 'Source Checkout stage running'
                checkout scm
            }
        }
        stage('Build') {
            steps {
                echo 'Build stage running'
                sh 'docker build -t 25RP20388-shareride-img .'
            }
        }
        stage('Test') {
            steps {
                echo 'Test stage running'
                // add test commands here if any
            }
        }
        stage('Deploy') {
            steps {
                echo 'Deploy stage running'
                // e.g., sh 'docker-compose up -d' if you want Jenkins to deploy
            }
        }
    }
}
