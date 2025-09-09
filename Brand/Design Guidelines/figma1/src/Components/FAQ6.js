import React from 'react'
import './FAQ6.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function FAQ6 () {
	return (
		<div className='FAQ6_FAQ6'>
			<div className='SectionTitle'>
				<span className='FAQs'>FAQs</span>
				<span className='LoremipsumdolorsitametconsecteturadipiscingelitSuspendissevariusenimineroselementumtristique'>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</span>
				<undefined className='Button'/>
			</div>
			<div className='Accordion'>
				<div className='AccordionItem'>
					<span className='Questiontextgoeshere'>Question text goes here</span>
					<div className='Plus'>
						<img className='Vector' src = {ImgAsset.FAQ6_Vector} />
					</div>
				</div>
				<div className='AccordionItem_1'>
					<span className='Questiontextgoeshere_1'>Question text goes here</span>
					<div className='Plus_1'>
						<img className='Vector_1' src = {ImgAsset.FAQ6_Vector_1} />
					</div>
				</div>
				<div className='AccordionItem_2'>
					<span className='Questiontextgoeshere_2'>Question text goes here</span>
					<div className='Plus_2'>
						<img className='Vector_2' src = {ImgAsset.FAQ6_Vector_2} />
					</div>
				</div>
				<div className='AccordionItem_3'>
					<span className='Questiontextgoeshere_3'>Question text goes here</span>
					<div className='Plus_3'>
						<img className='Vector_3' src = {ImgAsset.FAQ6_Vector_3} />
					</div>
				</div>
				<div className='AccordionItem_4'>
					<span className='Questiontextgoeshere_4'>Question text goes here</span>
					<div className='Plus_4'>
						<img className='Vector_4' src = {ImgAsset.FAQ6_Vector_4} />
					</div>
				</div>
			</div>
		</div>
	)
}