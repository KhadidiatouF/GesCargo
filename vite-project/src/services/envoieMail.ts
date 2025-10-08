// services/EmailService.ts

export interface EmailNotificationData {
    code: string;
    expediteurNom: string;
    expediteurPrenom: string;
    expediteurEmail: string;
    destinataireNom: string;
    destinatairePrenom: string;
    destinataireEmail: string;
    dateExpedition: string;
    dateArrivee: string;
    prix: number;
    libelle: string;
    poids: number;
    typeColis: string;
}

export class EmailService {
    // Configuration EmailJS (service gratuit)
    private static readonly EMAILJS_SERVICE_ID = 'your_service_id';
    private static readonly EMAILJS_TEMPLATE_ID = 'your_template_id';
    private static readonly EMAILJS_PUBLIC_KEY = 'your_public_key';
    private static readonly EMAILJS_API_URL = 'https://api.emailjs.com/api/v1.0/email/send';

    /**
     * Génère le contenu HTML de l'email
     */
    private static genererContenuEmail(data: EmailNotificationData, isExpediteur: boolean): string {
        const role = isExpediteur ? 'expéditeur' : 'destinataire';
        const nomDestinataire = isExpediteur 
            ? `${data.expediteurPrenom} ${data.expediteurNom}`
            : `${data.destinatairePrenom} ${data.destinataireNom}`;
        const autrePersonne = isExpediteur 
            ? `${data.destinatairePrenom} ${data.destinataireNom}`
            : `${data.expediteurPrenom} ${data.expediteurNom}`;

        return `
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    margin: 0; 
                    padding: 0; 
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    background: #ffffff; 
                    box-shadow: 0 0 10px rgba(0,0,0,0.1); 
                }
                .header { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    color: white; 
                    padding: 30px 20px; 
                    text-align: center; 
                }
                .header h1 { 
                    margin: 0; 
                    font-size: 28px; 
                    font-weight: 300; 
                }
                .content { 
                    padding: 30px; 
                }
                .code-section { 
                    background: #f8f9ff; 
                    border: 2px dashed #667eea; 
                    border-radius: 10px; 
                    padding: 20px; 
                    text-align: center; 
                    margin: 20px 0; 
                }
                .code { 
                    font-size: 32px; 
                    font-weight: bold; 
                    color: #667eea; 
                    font-family: 'Courier New', monospace; 
                    letter-spacing: 3px; 
                }
                .info-box { 
                    background: #f8f9fa; 
                    border-left: 4px solid #667eea; 
                    padding: 20px; 
                    margin: 20px 0; 
                    border-radius: 0 5px 5px 0; 
                }
                .info-row { 
                    display: flex; 
                    justify-content: space-between; 
                    margin: 10px 0; 
                    padding: 8px 0; 
                    border-bottom: 1px solid #e9ecef; 
                }
                .info-label { 
                    font-weight: bold; 
                    color: #495057; 
                }
                .info-value { 
                    color: #667eea; 
                }
                .footer { 
                    background: #f8f9fa; 
                    text-align: center; 
                    padding: 20px; 
                    font-size: 14px; 
                    color: #6c757d; 
                }
                .btn { 
                    display: inline-block; 
                    background: #667eea; 
                    color: white; 
                    padding: 12px 25px; 
                    text-decoration: none; 
                    border-radius: 5px; 
                    margin: 15px 0; 
                }
                .emoji { font-size: 20px; }
                @media (max-width: 600px) {
                    .info-row { flex-direction: column; }
                    .code { font-size: 24px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <span class="emoji">📦</span>
                    <h1>Confirmation de Colis</h1>
                    <p style="margin: 10px 0 0 0; opacity: 0.9;">Votre colis a été enregistré avec succès</p>
                </div>
                
                <div class="content">
                    <p style="font-size: 16px;">Bonjour <strong>${nomDestinataire}</strong>,</p>
                    
                    <p>Nous vous confirmons l'enregistrement de votre colis en tant qu'<strong>${role}</strong>.</p>
                    
                    <div class="code-section">
                        <p style="margin: 0 0 10px 0; font-weight: bold; color: #667eea;">CODE DE SUIVI</p>
                        <div class="code">${data.code}</div>
                        <p style="margin: 10px 0 0 0; font-size: 14px; color: #6c757d;">
                            <span class="emoji">💡</span> Conservez ce code précieusement
                        </p>
                    </div>
                    
                    <div class="info-box">
                        <h3 style="margin-top: 0; color: #667eea;">
                            <span class="emoji">📋</span> Détails du colis
                        </h3>
                        
                        <div class="info-row">
                            <span class="info-label">Expéditeur:</span>
                            <span class="info-value">${data.expediteurPrenom} ${data.expediteurNom}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Destinataire:</span>
                            <span class="info-value">${data.destinatairePrenom} ${data.destinataireNom}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Description:</span>
                            <span class="info-value">${data.libelle}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Poids:</span>
                            <span class="info-value">${data.poids} kg</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Type:</span>
                            <span class="info-value">${data.typeColis}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Date d'expédition:</span>
                            <span class="info-value">${new Date(data.dateExpedition).toLocaleDateString('fr-FR')}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="info-label">Arrivée prévue:</span>
                            <span class="info-value">${new Date(data.dateArrivee).toLocaleDateString('fr-FR')}</span>
                        </div>
                        
                        <div class="info-row" style="border-bottom: none; font-size: 18px;">
                            <span class="info-label">Prix total:</span>
                            <span class="info-value" style="font-weight: bold;">${data.prix.toLocaleString()} FCFA</span>
                        </div>
                    </div>
                    
                    <div class="info-box">
                        <h3 style="margin-top: 0; color: #667eea;">
                            <span class="emoji">📱</span> Prochaines étapes
                        </h3>
                        <ul style="padding-left: 20px;">
                            <li>Conservez votre code de suivi <strong>${data.code}</strong></li>
                            <li>Vous recevrez des notifications lors des changements d'état</li>
                            <li>Suivez votre colis en temps réel sur notre plateforme</li>
                            <li>Contactez-nous en cas de question</li>
                        </ul>
                    </div>
                </div>
                
                <div class="footer">
                    <p><strong>Merci de nous faire confiance pour vos envois !</strong></p>
                    <p>Pour toute question, n'hésitez pas à nous contacter.</p>
                    <p style="font-size: 12px; margin-top: 15px;">
                        Cet email a été généré automatiquement, merci de ne pas y répondre.
                    </p>
                </div>
            </div>
        </body>
        </html>
        `;
    }

    /**
     * Envoie un email à une personne spécifique
     */
    static async envoyerEmail(email: string, data: EmailNotificationData, isExpediteur: boolean): Promise<boolean> {
        try {
            const nomDestinataire = isExpediteur 
                ? `${data.expediteurPrenom} ${data.expediteurNom}`
                : `${data.destinatairePrenom} ${data.destinataireNom}`;
            
            const contenuHtml = this.genererContenuEmail(data, isExpediteur);
            
            const templateParams = {
                to_email: email,
                to_name: nomDestinataire,
                subject: `Confirmation de colis - Code: ${data.code}`,
                html_content: contenuHtml,
                code_colis: data.code,
                expediteur_nom: `${data.expediteurPrenom} ${data.expediteurNom}`,
                destinataire_nom: `${data.destinatairePrenom} ${data.destinataireNom}`,
                date_expedition: new Date(data.dateExpedition).toLocaleDateString('fr-FR'),
                date_arrivee: new Date(data.dateArrivee).toLocaleDateString('fr-FR'),
                prix: data.prix.toLocaleString(),
                libelle: data.libelle,
                poids: data.poids,
                type_colis: data.typeColis
            };

            const response = await fetch(this.EMAILJS_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    service_id: this.EMAILJS_SERVICE_ID,
                    template_id: this.EMAILJS_TEMPLATE_ID,
                    user_id: this.EMAILJS_PUBLIC_KEY,
                    template_params: templateParams
                })
            });

            if (response.ok) {
                console.log(`Email envoyé avec succès à ${email}`);
                return true;
            } else {
                console.error('Erreur lors de l\'envoi:', await response.text());
                return false;
            }
        } catch (error) {
            console.error('Erreur lors de l\'envoi de l\'email:', error);
            return false;
        }
    }

    /**
     * Envoie les emails à l'expéditeur et au destinataire
     */
    static async envoyerNotificationsEmail(data: EmailNotificationData): Promise<{success: boolean, details: string[]}> {
        const promisesEmail = [];
        const details: string[] = [];
        let successCount = 0;

        // Email à l'expéditeur
        if (data.expediteurEmail && data.expediteurEmail.trim()) {
            promisesEmail.push(
                this.envoyerEmail(data.expediteurEmail, data, true)
                    .then(success => {
                        if (success) {
                            details.push(`✅ Email envoyé à l'expéditeur (${data.expediteurEmail})`);
                            successCount++;
                        } else {
                            details.push(`❌ Échec email expéditeur (${data.expediteurEmail})`);
                        }
                        return success;
                    })
            );
        } else {
            details.push(` Email expéditeur non fourni`);
        }

        // Email au destinataire
        if (data.destinataireEmail && data.destinataireEmail.trim()) {
            promisesEmail.push(
                this.envoyerEmail(data.destinataireEmail, data, false)
                    .then(success => {
                        if (success) {
                            details.push(`✅ Email envoyé au destinataire (${data.destinataireEmail})`);
                            successCount++;
                        } else {
                            details.push(`❌ Échec email destinataire (${data.destinataireEmail})`);
                        }
                        return success;
                    })
            );
        } else {
            details.push(`Email destinataire non fourni`);
        }

        try {
            await Promise.allSettled(promisesEmail);
            
            return {
                success: successCount > 0,
                details
            };
        } catch (error) {
            console.error('Erreur lors de l\'envoi des notifications:', error);
            return {
                success: false,
                details: [' Erreur générale lors de l\'envoi des emails']
            };
        }
    }
}

// Service alternatif utilisant un backend
export class SimpleEmailService {
    /**
     * Envoie les emails via un endpoint backend
     */
    static async envoyerViaBackend(data: EmailNotificationData): Promise<{success: boolean, message: string}> {
        try {
            const response = await fetch('/api/send-email-notifications', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            return {
                success: response.ok && result.success,
                message: result.message || 'Emails envoyés'
            };
        } catch (error) {
            console.error('Erreur lors de l\'envoi via backend:', error);
            return {
                success: false,
                message: 'Erreur de connexion au serveur'
            };
        }
    }
}