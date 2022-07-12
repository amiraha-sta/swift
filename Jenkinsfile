pipeline{

    agent { 
        label 'linux-build'

    }
    environment {
        
        IMAGE_NAME = "repo.sport.gov.local:5000/swift_api_backend:v1.0"

        SERVICE = "swift"
        SERVICE_PLUS = "swift_plus"
        DOCKER_COMPOSE_SERVICE = 'swift_backend_api'
        SERVICE_VOLUME_LOCATION = "/var/lib/swift_logs"

        MASTER_COMPOSE = "docker-compose-master.yml"
        //MASTER_COMPOSE = "/var/www/docker/${SERVICE}/docker-compose-master.yml"
        MASTER_LOCATION = "/var/www/docker/${SERVICE}/"
        MASTER_LOCATION_PLUS = "/var/www/docker/${SERVICE_PLUS}/"

        GIT_REPO = 'git@172.30.0.150:/opt/git/swift.git'
        GIT_REPO_PLUS = 'git@172.30.0.150:/opt/git/swift_plus.git'

        SUPERVISOR_INI = "swift_horizon.ini"
        CRONJOBS = "cronjobs"
        
    }

    stages{


        //Other branches

        stage('init other branches'){
            when {
                expression {
                    env.BRANCH_NAME != 'development' && env.BRANCH_NAME != 'master'
                }
            }
            steps{ 
                echo 'init for branch ' + env.BRANCH_NAME
                sh "sudo git pull ${GIT_REPO} development"
                sh 'sudo git checkout development'
                sh "sudo git pull ${GIT_REPO} " + env.BRANCH_NAME
                echo 'development merged with branch ' + env.BRANCH_NAME
            }
        }

        stage('build other branches'){
            when {
                expression {
                    env.BRANCH_NAME != 'development' && env.BRANCH_NAME != 'master'
                }
            }
            steps{ 
                echo 'build for branch ' + env.BRANCH_NAME
                sh 'sudo docker compose up -d'
            }
        }


        stage('test other branches'){
            when {
                expression {
                    env.BRANCH_NAME != 'development' && env.BRANCH_NAME != 'master'
                }
            }

            steps{   
                
                echo 'test for branch ' + env.BRANCH_NAME
                sh "sudo docker exec ${DOCKER_COMPOSE_SERVICE} vendor/bin/phpunit tests/Feature"
                
            }
        }



        //Development branch
        stage('init development'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            steps{ 
                echo 'init for branch ' + env.BRANCH_NAME
                sh "sudo git pull ${GIT_REPO} master"
                sh 'sudo git checkout master'
                sh "sudo git pull ${GIT_REPO} " + env.BRANCH_NAME
                echo 'master merged with branch ' + env.BRANCH_NAME
            }
        }

        stage('build development'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            steps{ 
                echo 'build for branch ' + env.BRANCH_NAME
                sh 'sudo docker compose up -d'
            }
        }
        
        stage('test development'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }

            steps{   
                
                echo 'test for branch ' + env.BRANCH_NAME
                sh "sudo docker exec ${DOCKER_COMPOSE_SERVICE} vendor/bin/phpunit tests/Feature"
                emailext body: '${DEFAULT_CONTENT}\n Development Branch has passed tests and is now ready to be merged with master, please go to jenkins job and select proceed to merge or abort to not', to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]

                
            }
        }

        stage('merge with master input'){
            agent none
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            

            steps{
                script{
                    def userInput = input ( 
                        message: "Merge Master branch with Development?" ,
                        submitter: "admin,devops" ,
                        submitterParameter: 'submitter',
                        ok: "Merge"
                    )
                    env.USER = userInput
                    echo 'merged approved by ' + userInput
                }
            }
        }


        stage('merge with master'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            steps{
                sh "sudo git pull ${GIT_REPO} master"
                sh 'sudo git checkout master'
                sh "sudo git pull ${GIT_REPO} " + env.BRANCH_NAME
                sh "sudo git push ${GIT_REPO} master"
                emailext body: '${DEFAULT_CONTENT}\n Master branch has been merged with development branch\n Approved by ' + USER, to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]

                echo 'merged master branch pushed'
            }
        }


        stage('Build Docker Image'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            steps{
                sh "sudo docker build -t ${IMAGE_NAME} ."
            }
        }


        stage('Push Docker Image'){
            when {
                expression {
                    env.BRANCH_NAME == 'development'
                }
            }
            steps{
                sh "sudo docker push ${IMAGE_NAME}"
            }
        }



        //Master Stage
        stage('Init Master'){
            agent {
                label 'linux-deploy-servicedesk'
            }
            when {
                expression {
                    env.BRANCH_NAME == 'master'
                }
            }
            steps{

                sh "sudo docker compose -f ${MASTER_COMPOSE} down --rmi 'all'"

            }
        }


        stage('Deploy Master'){
            agent {
                label 'linux-deploy-servicedesk'
            }
            when {
                expression {
                    env.BRANCH_NAME == 'master'
                }
            }
            steps{

                sh "docker pull ${IMAGE_NAME}"
                sh "sudo docker compose  -f ${MASTER_COMPOSE} up -d  --build"
                sh "sudo cp ${SUPERVISOR_INI} /etc/supervisord.d/"
                sh "sudo systemctl restart supervisord.service"
                sh "crontab ${CRONJOBS}"
                echo 'master branch has been successfully deployed'

            }
        }



        /* //Master branch
        stage('init master'){
            agent { 
                label 'linux-deploy-servicedesk'
            }
            when {
                expression {
                    env.BRANCH_NAME == 'master'
                }
            }
            steps{ 
                script{
                    echo 'init for branch ' + env.BRANCH_NAME

                    //Check if production directory exists and if not create it

                    res = sh(script: "test -d ${MASTER_LOCATION} && echo '1' || echo '0' ", returnStdout: true).trim()
                    if(res=='1'){
                        sh "sudo docker compose -f ${MASTER_COMPOSE} down --rmi 'all'"
                        sh "sudo git -C ${MASTER_LOCATION} pull ${GIT_REPO} master"
                    } else {
                        sh "sudo mkdir -p ${MASTER_LOCATION}"
                        sh "sudo git -C ${MASTER_LOCATION} init"
                        sh "sudo git -C ${MASTER_LOCATION} pull ${GIT_REPO} master"

                        //check if production directory plus exists and if not create it

                        res2 = sh(script: "test -d ${MASTER_LOCATION_PLUS} && echo '1' || echo '0' ", returnStdout: true).trim()
                        if(res2=='1'){
                            sh "sudo git -C ${MASTER_LOCATION_PLUS} pull ${GIT_REPO_PLUS} master"
                        }else{
                            sh "sudo mkdir -p ${MASTER_LOCATION_PLUS}"
                            sh "sudo git -C ${MASTER_LOCATION_PLUS} init"
                            sh "sudo git -C ${MASTER_LOCATION_PLUS} pull ${GIT_REPO_PLUS} master"
                        }
                    }
                    
                    echo 'master branch init completed'
                }
            }
        }

        stage('deploy master'){
            agent { 
                label 'linux-deploy-servicedesk'
            }
            when {
                expression {
                    env.BRANCH_NAME == 'master'
                }
            }
            steps{ 
                echo 'build for branch ' + env.BRANCH_NAME
                sh "sudo docker compose  -f ${MASTER_COMPOSE} up -d  --build"
                sh "sudo cp ${SUPERVISOR_INI} /etc/supervisord.d/"
                sh "sudo systemctl restart supervisord.service"
                sh "crontab ${CRONJOBS}"
                echo 'master branch has been successfully deployed'
            }
        } */
    } 

    post {
        
        success {

            script {
                if (env.BRANCH_NAME != 'master' && env.BRANCH_NAME != 'development'){
                    sh "sudo git push ${GIT_REPO} development"
                    echo 'merged development branch pushed'
                   
                    emailext body: '${DEFAULT_CONTENT}\n Development branch has been merged with ' + env.BRANCH_NAME,to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]
                }

                if (env.BRANCH_NAME == 'master'){
                    emailext body: '${DEFAULT_CONTENT}\n Master branch has been merged and re deployed', to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]
                }
            }

            
            echo 'successful build'
        }


        failure {
            emailext body: '${DEFAULT_CONTENT}',to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]
            echo 'build failed'
        }

        aborted {
            emailext body: '${DEFAULT_CONTENT}\n Development and master merge has been aborted', to: '${DEFAULT_RECIPIENTS}',subject: '${DEFAULT_SUBJECT}', recipientProviders: [developers()]

        }

        cleanup {
            
            script{
                 
                if (env.BRANCH_NAME != 'master' && env.BRANCH_NAME != 'development'){
                    sh 'sudo git checkout ' + env.BRANCH_NAME
                }

                if (env.BRANCH_NAME != 'master'){
                    sh "sudo docker compose down --rmi 'all'"  
                    echo 'unmounted'          
                }
                
                if (env.BRANCH_NAME == 'master'){
                    if(currentBuild.currentResult == "FAILURE"){
                        sh "sudo docker compose  -f ${MASTER_COMPOSE} down"  
                        echo 'master cleanup'        
                    }  
                }
            }
            
            
        }
    }
}